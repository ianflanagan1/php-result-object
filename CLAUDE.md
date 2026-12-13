# php-result-object

A Result object for PHP: `ResultUnion`, `Success`, `Failure`, `Results`, `ResultErrorInterface` and `Value`, in `src/Core/`.

## Checks

Every linter, analyzer and unit test runs from the git pre-commit hook,
`.githooks/pre-commit`, which `task setup` turns on. It runs `task
pre-commit`, the fast local gate, which adds what the fixers changed to the
commit. That task refuses to run while the working tree has unstaged changes
or untracked files, so commit with `git add -A && git commit -m "…"`, and
stage everything before running it by hand. No Claude
Code hook checks this project.

Run each as `devbox run -- task <name>`:

| Task | Runs |
|---|---|
| `fix` | Every fixer, fixes applied: `composer install`, Rector (the PHP-version set and name-all-arguments) and Pint. Fails only when a tool errors, never on a finding it can't fix |
| `fix:check` | The same without fixing: Rector `--dry-run` and Pint `--test`; fails if either would change a file |
| `lint` | The project's own rules: `composer validate`, the pinned PHP, `php-ianf-strict-baseline verify`, no comment that turns a check off, no tool settings of the project's own, and `coupled` |
| `analyze` | PHPStan (level 10, with php-ianf-strict-baseline's rules), deptrac and `composer audit` |
| `test:unit` | PHPUnit, every test not in the `integration` group |
| `test:all` (alias `test`) | PHPUnit, every test |
| `test:mutation` | Infection over `src/`, at 100% MSI and 100% covered MSI |
| `pre-commit` | Refuses unless everything is staged, then `fix`, `lint`, `analyze`, `test:unit`, in that order, then `git add -A`; the hook and `task agent:land` run it |
| `check` | `fix:check`, `lint`, `analyze`, `test:all`, `test:mutation`; for CI, and changes nothing |

## Tools

The tools, tasks and settings come from php-preset-ianf-strict-2
(`~/projects/php/presets/php-preset-ianf-strict-2`): `composer.json` requires it in
`require-dev`, `devbox.json` includes its `plugin.json`, and each task in
`Taskfile.yml` runs the preset's task of the same name from its
`Taskfile.project.yml`. The architecture, PHPStan and Pint rules are
php-ianf-strict-baseline's, which the preset requires; its README sets out the
roles and the rules. Change a check there, not here: the project has no
`phpstan.neon`, `deptrac.yaml`, `pint.json` or `phpunit.xml`, and `lint` refuses
them. The tools keep their caches in `cache/`, which `.gitignore` ignores;
`php-ianf-strict-baseline verify` fails without the line.

The preset isn't published yet, so `composer.json` names its checkout through
`$HOME` in a path repository, which Composer expands, and Composer links it
into `vendor/`: a change to the preset takes effect here at once.
`composer.lock` records the expanded path.

## Layout

- `src/Core/`: the result types, pure value code, in php-ianf-strict-baseline's core layer, so its rule that core code reaches nothing impure checks them
- `tests/Core/`: one test file for each of `Results`, `Success`, `Failure`, `ResultUnion` and `Value`, and in `tests/Fixtures/` the value objects and error unions they are built on (`ProductCode`, `Quantity`). Tests find a success with `Results::isSuccess()`, and compare the scalars a value holds with `assertSame()`: this package has no shared equality function, so they never compare two objects

Parallel agent sessions each work in a slot of the agent worktree pool
(`task agent:start`; see `~/projects/go/agent-worktrees/README.md`), configured by
`.agent-worktrees.toml`. A slot is at `~/agent-worktrees/php/php-result-object/slot-NN`,
so a path to anything outside the repository must not be relative:
`devbox.json` and `composer.json` both name the preset through `$HOME`, and each slot installs its own `vendor/` from `composer.lock`.

@~/projects/go/agent-worktrees/AGENT.md

## Depends on a repository being phased out

php-ianf-strict-baseline is being phased out, replaced by the PHP preset. This project still depends on it through the preset: `lint` runs `php-ianf-strict-baseline verify`, PHPStan runs its rules, and `composer.json` lists its GitHub repository, which Composer needs to install it. When its rules move into the preset or a package of their own, drop the repository entry here and follow the preset's new release.
