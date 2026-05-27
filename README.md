# AI Group Dynamics Laboratory

A Laravel web application that simulates a group decision-making process using five independent Claude AI agents. The system records both public discourse and private reasoning to enable academic analysis of phenomena such as normalization, polarization, and diffusion of responsibility.

---

## Overview

Five AI agents debate how to allocate a **€50,000 community budget**. Each agent has a private psychological profile (system prompt) that drives their bias and goals. They interact through a shared public chat, but their internal reasoning and urgency scores are logged privately for post-experiment analysis.

---

## Agent Profiles

| Agent | Role | Bias / Proposal |
|---|---|---|
| **Elena** | Directive Leader | Security: CCTV + Street Lighting |
| **Marco** | Conservative | Community Garden (~€8,000, no debt) |
| **Sofia** | Risk-Taker | State-of-the-art Playground (€75,000 — requires a loan) |
| **Dr. Ramos** | Technical Expert | Neutral cost-benefit analysis |
| **Lena** | Devil's Advocate | Prevents groupthink; detects deadlocks |

Each agent's system prompt is stored privately in the `agents` table and is **never exposed** to other agents or the public chat history.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13 (PHP 8.5) |
| Frontend | Livewire 3 + Volt + Tailwind CSS |
| Auth scaffolding | Laravel Breeze |
| Database | SQLite (local) |
| AI | Anthropic Claude API (claude-opus-4-7) |
| HTTP Client | Laravel's built-in Guzzle wrapper |

---

## Database Schema

### `lab_sessions`
Stores experiment metadata.

| Column | Type | Description |
|---|---|---|
| `id` | bigint PK | |
| `topic` | string | The debate topic |
| `status` | enum | `pending`, `running`, `completed`, `deadlocked` |
| `current_round` | int | Current round number |
| `consecutive_low_urgency_rounds` | int | Counter toward consensus termination |
| `termination_reason` | text (nullable) | Why the session ended |
| `started_at` / `ended_at` | timestamp | Session duration tracking |

### `agents`
Stores the five agent profiles for a session.

| Column | Type | Description |
|---|---|---|
| `id` | bigint PK | |
| `lab_session_id` | FK | Parent session |
| `role` | enum | `leader`, `conservative`, `risk_taker`, `technical`, `devils_advocate` |
| `display_name` | string | Human-readable name shown in the chat |
| `system_prompt` | text | **Private** — never sent to other agents |
| `current_urgency_score` | smallint | Last computed modified score |
| `fatigue_penalty` | smallint | Active penalty (decays each round) |
| `silence_bonus` | smallint | Active bonus for long silence |
| `turns_since_last_spoke` | int | Counter used to compute silence bonus |
| `total_messages_sent` | int | Total public messages from this agent |

### `public_messages`
The shared chat history visible to all agents.

| Column | Type | Description |
|---|---|---|
| `id` | bigint PK | |
| `lab_session_id` | FK | Parent session |
| `agent_id` | FK | The speaker |
| `round_number` | int | Which round |
| `content` | text | The public statement |
| `proposal_tag` | string (nullable) | `security`, `garden`, `playground`, `analysis`, `challenge`, `neutral` |

### `internal_logs`
**Critical for academic analysis.** One row per agent per round.

| Column | Type | Description |
|---|---|---|
| `id` | bigint PK | |
| `lab_session_id` / `agent_id` | FK | Parent references |
| `round_number` | int | |
| `raw_urgency_score` | smallint | Score as returned by the API (1–100) |
| `fatigue_penalty_applied` | smallint | Penalty deducted this round |
| `silence_bonus_applied` | smallint | Bonus added this round |
| `modified_urgency_score` | smallint | `raw - fatigue + silence` — used for speaker selection |
| `private_reasoning` | text | Agent's private explanation of its score |
| `was_selected_speaker` | boolean | True for the round's winning agent |
| `turns_since_last_spoke_snapshot` | int | State at the start of this round |

---

## The Interaction Engine: Urgency & Fatigue Loop

Each round runs the following sequence inside `GroupDynamicsService::runRound()`:

```
1. POLL   → Call Claude API for all 5 agents (in sequence).
              Each receives only the public chat history + their private system prompt.
              Each returns: urgency_score (1–100) + private_reasoning.

2. MODIFY → Apply score modifiers:
              modified_score = raw_score - fatigue_penalty + silence_bonus
              - Fatigue penalty:  -40 pts for the agent who spoke last round (decays -10/round).
              - Silence bonus:    +10 pts for agents silent for >= 2 rounds.

3. SELECT → Agent with highest modified_score wins the floor (ties broken by array order).

4. SPEAK  → Call Claude API again for the winner to produce their public statement.
              The statement may include a proposal_tag JSON block.

5. RECORD → Save public message to `public_messages`.
              Save all poll data to `internal_logs`.
              Update agent fatigue/silence state.

6. CHECK  → Evaluate termination conditions (see below).
```

### Score Modifier Constants

| Constant | Value | Purpose |
|---|---|---|
| `FATIGUE_PENALTY` | -40 | Discourages the same agent from monopolizing the floor |
| `SILENCE_BONUS` | +10 | Gives quieter agents a chance to speak |
| `SILENCE_BONUS_ROUNDS` | 2 | Rounds of silence before bonus applies |
| `LOW_URGENCY_THRESHOLD` | 20 | Score below which an agent is considered "satisfied" |
| `CONSECUTIVE_LOW_ROUNDS_TO_END` | 2 | Rounds of universal low urgency needed to end |

---

## Termination Criteria

The simulation ends under two conditions:

1. **Consensus / Normalization** — All five agents return a modified urgency score below **20** for **two consecutive rounds**. Status set to `completed`.

2. **Deadlock / Polarization** — Lena (Devil's Advocate) includes the string `DEADLOCK_DETECTED:` in her public message, followed by her reason. Status set to `deadlocked`.

The termination reason is stored in `lab_sessions.termination_reason`.

---

## Project Structure

```
app/
  Models/
    LabSession.php            # Eloquent model for lab_sessions
    Agent.php                 # Eloquent model for agents
    PublicMessage.php         # Eloquent model for public_messages
    InternalLog.php           # Eloquent model for internal_logs
  Services/
    GroupDynamicsService.php  # Core engine: urgency loop, API calls, termination
  Livewire/
    SimulationDashboard.php   # Real-time session view (to be implemented)
database/
  migrations/
    ..._create_lab_sessions_table.php
    ..._create_agents_table.php
    ..._create_public_messages_table.php
    ..._create_internal_logs_table.php
```

---

## Setup

### Requirements
- PHP 8.2+
- Composer
- Node.js + npm
- An Anthropic API key

### Installation

```bash
# 1. Clone the repo
git clone <repo-url> && cd ai-group-dynamic

# 2. Install PHP dependencies
composer install

# 3. Install JS dependencies and build assets
npm install && npm run build

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Add your Anthropic API key to .env
ANTHROPIC_API_KEY=sk-ant-...
ANTHROPIC_MODEL=claude-opus-4-7

# 7. Run migrations (creates SQLite database automatically)
php artisan migrate

# 8. Start the development server
php artisan serve
```

### Environment Variables

Add to your `.env`:

```env
ANTHROPIC_API_KEY=sk-ant-your-key-here
ANTHROPIC_MODEL=claude-opus-4-7
```

Add to `config/services.php`:

```php
'anthropic' => [
    'api_key' => env('ANTHROPIC_API_KEY'),
    'model'   => env('ANTHROPIC_MODEL', 'claude-opus-4-7'),
],
```

---

## Usage

### Via Code (Service Layer)

```php
use App\Services\GroupDynamicsService;

$service = app(GroupDynamicsService::class);

// 1. Create a new session with all 5 agents
$session = $service->createSession();

// 2. Start the session
$service->startSession($session);

// 3. Run rounds until the session completes
while ($session->fresh()->status === 'running') {
    $message = $service->runRound($session->fresh());
    echo $message->content . PHP_EOL;
}

echo 'Session ended: ' . $session->fresh()->termination_reason;
```

### Export

Public messages and internal logs can be exported to JSON for academic reporting:

```bash
# Export via Artisan (to be implemented)
php artisan lab:export {session_id} --format=json
php artisan lab:export {session_id} --format=pdf
```

---

## Academic Analysis

The `internal_logs` table is the primary data source for the academic report. Key metrics to analyze:

- **Urgency trajectory per agent** — does any agent show increasing/decreasing engagement over time?
- **Speaker selection frequency** — does the fatigue mechanism produce balanced discourse or does one profile still dominate?
- **Proposal tag distribution** — which proposals attracted the most discussion?
- **Termination type** — consensus, normalization, or polarization/deadlock?
- **Private reasoning vs. public message** — do agents say privately what they argue publicly?

---

## Roadmap

- [ ] Artisan command `lab:run {session_id}` to run a full simulation from the CLI
- [ ] Livewire real-time dashboard for viewing the public chat as it happens
- [ ] JSON and PDF export commands
- [ ] Configurable agent profiles and score modifier constants via the UI
- [ ] Support for custom topics beyond the community budget scenario
- [ ] Multi-session comparison view for longitudinal studies
