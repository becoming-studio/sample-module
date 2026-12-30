---
name: example-prompts
description: Change the template of the prompt builder and read what members entered.
---

# Prompt builder

The prompt builder gives members a finished prompt for a topic they enter (`/prompt-builder`).

- `example_prompts.get` returns the template and the number of entries.
- `example_prompts.set` saves a new template. It must contain `{topic}` and have at most 4000 characters.
- `example_prompts.entries` lists what members entered, newest first.

Ask the admin before you replace a template they wrote.
