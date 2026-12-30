# Prompt builder: a sample module for becoming.studio

A complete, small module to copy from. The admin writes one prompt template with the placeholder `{topic}`; a member
enters a topic and gets the finished prompt to copy.

It shows every part a first module needs: a member page with a form, a sidebar entry, an admin page that saves a long
text, operations for the MCP server, own tables, German strings and a skill.

- Walkthrough of every file: https://becoming.studio/en/docs/build-a-module
- Every manifest key and helper: https://becoming.studio/en/docs/module-reference
- Rules and submission: https://becoming.studio/en/docs/submit-a-module

The publisher of this sample is `example` and the module name is `prompts`, so the module id is `example-prompts`.
Before you submit your own module, replace `example` everywhere: the id, the namespace, the table names, the tool name
and the names of the operations.

The source is public: https://github.com/becoming-studio/sample-module (MIT licence, `LICENSE.txt`). Copy it freely.

We test this module with every release of the platform: it passes the automatic review, installs with its tables, and
its pages work.
