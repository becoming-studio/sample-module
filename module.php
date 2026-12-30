<?php
// Sample module of an outside developer: a prompt builder. The admin writes one prompt template with the placeholder
// {topic}; a member enters a topic and gets the finished prompt to copy. It shows every part a first module needs:
// a member page with a form, a sidebar entry, an admin page that saves a long text, operations for the MCP server,
// own tables, German strings. Publisher "example", name "prompts": the id is example-prompts.
declare(strict_types=1);

use App\AdminKit;
use App\Auth;
use App\Csrf;
use App\Http;
use App\Router;
use App\View;
use Modules\ExamplePrompts\Prompts;

return [
    // <publisher>-<name>. Classes live in Modules\ExamplePrompts (src/), tables start with mod_example_prompts__.
    'id' => 'example-prompts',
    // The module API this code was written for (App\Sdk::VERSION). An instance with a lower version refuses the module.
    'sdk' => 1,
    'title' => static fn (): string => t('Prompt builder'),
    'description' => static fn (): string => t('Members enter a topic and get a finished prompt to copy. You write the template.'),
    // An outside module is never on by itself: the admin installs it and turns it on.
    'default' => false,
    'switch' => 'admin',

    // One MCP tool, named after the module. Each action maps to an operation of 'ops'.
    'mcp' => ['example_prompts' => ['Prompt builder: the template and what members entered.',
        ['get' => 'example_prompts_get', 'set' => 'example_prompts_set', 'entries' => 'example_prompts_entries']]],

    // Operations: the one way this module's admin side reads and writes. The MCP server and the admin pages call the
    // same ones. $add(name, description, fields, required fields, writes?, handler). Names start with the module id.
    'ops' => static function (callable $add, \Closure $str, \Closure $int): void {
        $add('example_prompts_get', 'The prompt template and the number of entries.', [], [], false,
            static fn (): array => ['template' => Prompts::template(), 'entries' => Prompts::count()]);
        $add('example_prompts_set', 'Save the prompt template; {topic} stands for what the member enters.',
            ['template' => $str('The template, up to 4000 characters, with {topic}')], ['template'], true,
            static fn (array $a): array => ['template' => Prompts::saveTemplate((string) $a['template'])]);
        $add('example_prompts_entries', 'What members entered, newest first.', ['limit' => $int('At most this many (default 50)')], [], false,
            static fn (array $a): array => Prompts::latest((int) ($a['limit'] ?? 50)));
    },

    // Admin pages. $ui is the AdminKit: it checks the admin, reads and writes through the operations above and renders
    // the page in the admin layout. A handler gets the {placeholders} of its path as string arguments.
    'admin_nav' => static fn (): array => [['group' => 'content', 'after' => '', 'link' => ['/admin/example-prompts', t('Prompt builder'), 'admin:example-prompts']]],
    'admin_routes' => static function (Router $r, AdminKit $ui): void {
        $r->get('/admin/example-prompts', static function () use ($ui): void {
            $ui->page('@example-prompts/admin', t('Prompt builder'), 'example-prompts', [[t('Prompt builder'), null]],
                ['data' => $ui->run('example_prompts', 'get', []), 'entries' => $ui->run('example_prompts', 'entries', ['limit' => 20])]);
        });
        // act(): CSRF check, the operation as the signed-in admin, then back with "Saved." or the refusal.
        // args(): the posted fields as operation arguments; 'raw' keeps the line breaks of a long text.
        $r->post('/admin/example-prompts', static function () use ($ui): void {
            $ui->act('example_prompts', 'set', $ui->args(['template' => 'raw']), '/admin/example-prompts');
        });
    },

    // Member pages. Auth::require() gives the signed-in member (id, email, name, is_admin) or sends a guest to the
    // sign-in and back. View::page() renders a template of this module in the member layout ('app').
    'routes' => static function (Router $r): void {
        $show = static function (array $member, array $more = [], int $status = 200): never {
            View::page('@example-prompts/builder', $more + ['title' => t('Prompt builder'), 'member' => $member, 'nav' => 'example-prompts',
                'topic' => '', 'error' => '', 'prompt' => '', 'entries' => Prompts::ofMember((int) $member['id'])], 'app', $status);
        };
        $r->get('/prompt-builder', static function () use ($show): void {
            $show(Auth::require());
        });
        $r->post('/prompt-builder', static function () use ($show): void {
            $member = Auth::require();
            $topic = trim(Http::post('topic'));
            // Every form post checks the token that Csrf::field() put into the form.
            $error = !Csrf::valid() ? t('The form expired. Try again.') : Prompts::problem($topic);
            if ($error !== '') {
                $show($member, ['topic' => $topic, 'error' => $error], 422);
            }
            Prompts::add((int) $member['id'], $topic);
            $show($member, ['prompt' => Prompts::fill($topic)]);
        });
        // Own rows only: the delete names the member, so nobody removes the entry of somebody else.
        $r->post('/prompt-builder/{id}/delete', static function (string $id): void {
            $member = Auth::require();
            if (Csrf::valid() && ctype_digit($id)) {
                Prompts::remove((int) $member['id'], (int) $id);
            }
            Http::redirect('/prompt-builder');
        });
    },

    // One group in the member sidebar: ['id', 'title', 'links' => [[href, label, nav key], ...]]. The nav key is the
    // 'nav' value of the page, so the entry is marked while the page is open.
    'member_nav' => static fn (array $member): array => [['id' => 'example-prompts', 'title' => t('Tools'),
        'links' => [['/prompt-builder', t('Prompt builder'), 'example-prompts']]]],
];
