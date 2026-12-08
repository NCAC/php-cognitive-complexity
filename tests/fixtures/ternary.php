<?php declare(strict_types=1);

// Fixture: ternary operators
//
// A ternary is a structural increment: +1 + nesting level, and it
// increases the nesting level for its operands (spec / SonarQube S3776).
//
// Score breakdown:
//   single ternary        → +1
//   two ternaries         → +2
//   ternary inside if     → if: +1(nesting=0), ternary: +1+1 → total 3

function ternary_single(int $x): string {
  return $x > 0 ? 'positive' : 'non-positive';  // +1
}
// Expected: 1

function ternary_double(int $x, int $y): string {
  $a = $x > 0 ? 'pos' : 'neg';   // +1
  $b = $y > 0 ? 'pos' : 'neg';   // +1

  return $a . $b;
}
// Expected: 2

function ternary_inside_if(int $x): string {
  if ($x !== 0) {                             // +1 (nesting=0) → 1
    return $x > 0 ? 'positive' : 'negative'; // +1+1 (nesting=1) → 3
  }

  return 'zero';
}
// Expected: 3

function ternary_with_logical(bool $a, bool $b, int $x): string {
  // +1 (outer ternary, nesting=0) +1 (&&) +1+1 (inner ternary, nesting=1) = 4
  return ($a && $b) ? 'both' : ($x > 0 ? 'pos' : 'neg');
}
// Expected: 4

/**
 * @param list<mixed> $xs
 */
function ternary_inside_foreach(array $xs): void {
  foreach ($xs as $x) {     // +1 (nesting=0) → 1
    $y = $x ? 1 : 2;        // +1+1 (nesting=1) → 3
  }
}
// Expected: 3

function ternary_inside_if_issue(mixed $a): int {
  if ($a) {                 // +1 (nesting=0) → 1
    return $a ? 1 : 2;      // +1+1 (nesting=1) → 3
  }

  return 0;
}
// Expected: 3
