<?php

/**
 * Format a numeric duration in weeks as "1 week" or "<N> weeks".
 */
function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/**
 * Return only the courses matching the specified difficulty level.
 */
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

/**
 * Build a list of "Title (Length)" summary strings for each course.
 */
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}

/**
 * Sum the total duration in weeks across all courses.
 */
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
