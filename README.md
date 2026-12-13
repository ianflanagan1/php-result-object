# php-result-object

A Result object for PHP. A function that can fail returns a `ResultUnion<T, E>`: a `Success<T>` holding the value it made, or a `Failure<E>` holding why it made none. It never throws for a failure its caller could handle, and never returns `false`, `null` or a string to mean one.

| Class | What it is |
|---|---|
| `ResultUnion` | The sealed union of `Success` and `Failure`, covariant in both type arguments, so a function returns the `Failure` another gave it as it is |
| `Success`, `Failure` | Its two variants, built by `Success::of($value)` and `Failure::of($error)`, both marked `#[\NoDiscard]` |
| `Results` | The functions over a result: `Results::isSuccess($result)`, which narrows a result to its variant and keeps the type arguments that `instanceof Success` drops |
| `ResultErrorInterface` | The interface every error type implements: an enum, or a sealed union's interface that extends it |
| `Value` | The interface that marks a type as a value; results and errors are values |

```php
use IanFlanagan\PhpResultObject\Core\Failure;
use IanFlanagan\PhpResultObject\Core\Results;
use IanFlanagan\PhpResultObject\Core\ResultUnion;
use IanFlanagan\PhpResultObject\Core\Success;
use IanFlanagan\PhpResultObject\Core\Value;

final readonly class Quantity implements Value
{
    private function __construct(public int $units) {}

    /**
     * @return ResultUnion<self, QuantityErrorUnion>
     */
    #[\NoDiscard]
    public static function parse(string $input): ResultUnion
    {
        if (preg_match('/^-?\d+$/', $input) !== 1) {
            return Failure::of(NotAWholeNumber::fromInput($input));
        }

        $units = (int) $input;

        return $units > 0 ? Success::of(new self($units)) : Failure::of(NotPositive::fromUnits($units));
    }
}

$result = Quantity::parse($text);
if (Results::isSuccess($result)) {
    $result->value->units;                     // a Quantity
} else {
    $message = match (true) {
        $result->error instanceof NotAWholeNumber => "\"{$result->error->input}\" is not a whole number",
        $result->error instanceof NotPositive => "{$result->error->units} is not greater than zero",
    };
}
```

A caller matches exhaustively on the error's own family, with no `default` arm, so that adding an error to the family fails PHPStan at every match that must handle it. `tests/Fixtures/` holds this `Quantity` and a `ProductCode`, with their error unions, and the tests state how each class behaves.

## Development

The tools, their settings and the tasks come from php-preset-ianf-strict-2, which `composer.json` requires; PHP and Composer come from the project's devbox. Until the preset is published, `composer.json` names its local checkout, `$HOME/projects/php/presets/php-preset-ianf-strict-2`, in a path repository.

Run `devbox run -- task setup` once after cloning: it installs the dependencies and turns on the git pre-commit hook in `.githooks/`. Before each commit the hook runs `task pre-commit`, which applies Rector and Pint, then runs `composer validate`, `php-ianf-strict-baseline verify`, PHPStan, deptrac, `composer audit` and the unit tests, and adds the fixers' changes to the commit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked. `devbox run -- task check` is CI's version: it changes nothing, fails where a fixer would change a file, and runs the integration and mutation tests too. `devbox run -- task --list` lists the rest.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.
