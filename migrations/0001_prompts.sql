-- Prompt builder (sample module): the texts the admin wrote and one row per topic a member entered.
-- A module owns only tables named mod_<id>__<name>. A reference to a table of the app says ON DELETE CASCADE or
-- SET NULL, so the module never blocks a delete of the app: when a member goes, their entries go too.
CREATE TABLE mod_example_prompts__texts (
    name text PRIMARY KEY,
    body text NOT NULL DEFAULT '',
    updated_at timestamptz NOT NULL DEFAULT now()
);
CREATE TABLE mod_example_prompts__entries (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    member_id bigint NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    topic text NOT NULL,
    created_at timestamptz NOT NULL DEFAULT now()
);
CREATE INDEX mod_example_prompts__entries_member ON mod_example_prompts__entries (member_id, id);
