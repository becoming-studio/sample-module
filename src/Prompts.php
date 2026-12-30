<?php
declare(strict_types=1);

namespace Modules\ExamplePrompts;

use App\Db;
use App\Mcp\ToolError;

/**
 * The data of the prompt builder: one template (mod_example_prompts__texts) and the topics members entered
 * (mod_example_prompts__entries). Db::pdo() is the app's database connection; every query is a prepared statement.
 */
final class Prompts
{
    public const DEFAULT_TEMPLATE = "You are an expert on {topic}.\nExplain {topic} to a beginner in five short steps.";
    private const MAX_TEMPLATE = 4000;
    private const MAX_TOPIC = 120;

    public static function template(): string
    {
        $body = Db::pdo()->query("SELECT body FROM mod_example_prompts__texts WHERE name = 'template'")->fetchColumn();
        return is_string($body) && $body !== '' ? $body : self::DEFAULT_TEMPLATE;
    }

    /** A refusal is a ToolError: the admin page shows its text, the MCP server returns it to the assistant. */
    public static function saveTemplate(string $template): string
    {
        $template = trim(str_replace("\r\n", "\n", $template));
        if ($template === '' || mb_strlen($template) > self::MAX_TEMPLATE) {
            throw new ToolError(t('The template needs 1 to %d characters.', self::MAX_TEMPLATE));
        }
        if (!str_contains($template, '{topic}')) {
            throw new ToolError(t('The template needs the placeholder {topic}.'));
        }
        Db::pdo()->prepare("INSERT INTO mod_example_prompts__texts (name, body) VALUES ('template', :b)
            ON CONFLICT (name) DO UPDATE SET body = EXCLUDED.body, updated_at = now()")->execute(['b' => $template]);
        return $template;
    }

    /** '' when the topic is fine, else the message for the member. */
    public static function problem(string $topic): string
    {
        return $topic === '' || mb_strlen($topic) > self::MAX_TOPIC ? t('Enter a topic of at most %d characters.', self::MAX_TOPIC) : '';
    }

    public static function fill(string $topic): string
    {
        return str_replace('{topic}', $topic, self::template());
    }

    public static function add(int $memberId, string $topic): void
    {
        Db::pdo()->prepare('INSERT INTO mod_example_prompts__entries (member_id, topic) VALUES (:m, :t)')->execute(['m' => $memberId, 't' => $topic]);
    }

    /** The member's own entries, newest first. @return list<array{id:int,topic:string,created_at:string}> */
    public static function ofMember(int $memberId): array
    {
        $stmt = Db::pdo()->prepare('SELECT id, topic, created_at FROM mod_example_prompts__entries WHERE member_id = :m ORDER BY id DESC LIMIT 20');
        $stmt->execute(['m' => $memberId]);
        return array_map(static fn (array $r): array => ['id' => (int) $r['id'], 'topic' => (string) $r['topic'], 'created_at' => (string) $r['created_at']], $stmt->fetchAll());
    }

    /** Removes an entry only when it belongs to this member. */
    public static function remove(int $memberId, int $id): void
    {
        Db::pdo()->prepare('DELETE FROM mod_example_prompts__entries WHERE id = :id AND member_id = :m')->execute(['id' => $id, 'm' => $memberId]);
    }

    public static function count(): int
    {
        return (int) Db::pdo()->query('SELECT count(*) FROM mod_example_prompts__entries')->fetchColumn();
    }

    /** For the admin and the MCP server. @return list<array{id:int,member_id:int,topic:string,created_at:string}> */
    public static function latest(int $limit): array
    {
        $stmt = Db::pdo()->prepare('SELECT id, member_id, topic, created_at FROM mod_example_prompts__entries ORDER BY id DESC LIMIT :n');
        $stmt->bindValue('n', max(1, min(500, $limit)), \PDO::PARAM_INT);
        $stmt->execute();
        return array_map(static fn (array $r): array => ['id' => (int) $r['id'], 'member_id' => (int) $r['member_id'], 'topic' => (string) $r['topic'],
            'created_at' => (string) $r['created_at']], $stmt->fetchAll());
    }
}
