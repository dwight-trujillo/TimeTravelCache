<?php

/**
 * TimeTravelCache – stores a timestamped history of values per key.
 * Provides full time‑travel capabilities: index/timestamp access, revert,
 * history pruning, and unambiguous null handling via entry getters.
 */
class TimeTravelCache
{
    /** @var array<string, array<array{value:mixed, timestamp:int}>> */
    private array $storage = [];
    private int $maxHistory;

    public function __construct(int $maxHistory = 10)
    {
        $this->maxHistory = max(1, $maxHistory);
    }

    public function set(string $key, mixed $value): void
    {
        $entry = ['value' => $value, 'timestamp' => time()];
        if (!isset($this->storage[$key])) {
            $this->storage[$key] = [];
        }
        $this->storage[$key][] = $entry;
        if (count($this->storage[$key]) > $this->maxHistory) {
            array_shift($this->storage[$key]);
        }
    }

    public function has(string $key): bool
    {
        return !empty($this->storage[$key]);
    }

    public function countHistory(string $key): int
    {
        return isset($this->storage[$key]) ? count($this->storage[$key]) : 0;
    }

    public function get(string $key): mixed
    {
        $entry = $this->getLatestEntry($key);
        return $entry ? $entry['value'] : null;
    }

    public function getLatestEntry(string $key): ?array
    {
        $history = $this->storage[$key] ?? [];
        return empty($history) ? null : end($history);
    }

    public function getEarliestEntry(string $key): ?array
    {
        $history = $this->storage[$key] ?? [];
        return empty($history) ? null : reset($history);
    }

    public function getByIndex(string $key, int $index): mixed
    {
        $entry = $this->getEntryByIndex($key, $index);
        return $entry ? $entry['value'] : null;
    }

    public function getEntryByIndex(string $key, int $index): ?array
    {
        $history = $this->storage[$key] ?? [];
        $count = count($history);
        if ($count === 0) return null;
        if ($index < 0) $index = $count + $index;
        return ($index >= 0 && $index < $count) ? $history[$index] : null;
    }

    public function getByTimestamp(string $key, int $timestamp): mixed
    {
        $entry = $this->getEntryByTimestamp($key, $timestamp);
        return $entry ? $entry['value'] : null;
    }

    public function getEntryByTimestamp(string $key, int $timestamp): ?array
    {
        $history = $this->storage[$key] ?? [];
        foreach ($history as $entry) {
            if ($entry['timestamp'] === $timestamp) return $entry;
        }
        return null;
    }

    public function getHistory(string $key): ?array
    {
        return $this->storage[$key] ?? null;
    }

    public function revertToIndex(string $key, int $index): bool
    {
        $entry = $this->getEntryByIndex($key, $index);
        if ($entry === null) return false;
        $this->set($key, $entry['value']);
        return true;
    }

    public function revertToTimestamp(string $key, int $timestamp): bool
    {
        $entry = $this->getEntryByTimestamp($key, $timestamp);
        if ($entry === null) return false;
        $this->set($key, $entry['value']);
        return true;
    }

    public function clearHistoryBeforeTimestamp(string $key, int $timestamp): int
    {
        $history = $this->storage[$key] ?? [];
        $originalCount = count($history);
        $newHistory = array_filter($history, fn($entry) => $entry['timestamp'] >= $timestamp);
        $this->storage[$key] = array_values($newHistory);
        return $originalCount - count($this->storage[$key]);
    }

    public function clear(string $key): void
    {
        unset($this->storage[$key]);
    }

    public function clearAll(): void
    {
        $this->storage = [];
    }
}
