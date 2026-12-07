<?php
function formatDuration($weeks){
    return $weeks === 1
        ? "1 week"
        : $weeks . " weeks";
}
function getTopicsByLevel($topics, $level){
    return array_filter(
        $topics,
        fn($topic) =>
        $topic["category"]["Level"] === $level
    );
}
function getTopicSummaries($topics){
    return array_map(
        fn($topic) =>
        $topic["title"] .
        " (" .
        formatDuration(
            $topic["category"]["Length"]
        ) .
        ")",
        $topics
    );

}
function getTotalWeeks($topics){
    return array_reduce(
        $topics,
        fn($total, $topic) =>
        $total +
        $topic["category"]["Length"],
        0
    );

}