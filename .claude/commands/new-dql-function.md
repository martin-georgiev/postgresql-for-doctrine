# Create a new DQL function: $ARGUMENTS

## 1. Find the right pattern

Search `src/MartinGeorgiev/Doctrine/ORM/Query/AST/Functions/` for an existing function most similar to $ARGUMENTS. Read it and its base class. Read its tests too.

Subdirectories map to PostgreSQL extensions or built-in domains: `PostGIS/`, `Network/`, `Ltree/`, `Vector/` (pgvector), `Fuzzystrmatch/`, `Trgm/` (pg_trgm), `Hstore/`. Functions from a new PostgreSQL extension get their own subdirectory. Core PostgreSQL functions go in the root `Functions/` directory.

## 2. Create the function class

Follow the reference function's structure. Key rules:
- Pure numeric functions: extend `BaseArithmeticFunction` (uses `SimpleArithmeticExpression`), override `getMinArgumentCount()`/`getMaxArgumentCount()` for multi-arg. Do NOT extend `BaseVariadicFunction` directly for numeric-only functions.
- Only use `BaseVariadicFunction` directly when different node types are needed per argument position (e.g., `StringPrimary` mixed with `SimpleArithmeticExpression`).
- Numeric arguments use `SimpleArithmeticExpression`, not `ArithmeticPrimary`, which rejects a signed number such as `-1`
- Boolean parameters use `StringPrimary`, not `SimpleArithmeticExpression` (see `.ai-tools/rules/variadic-functions.md`)
- Use `BooleanValidationTrait` for boolean validation
- Order node mapping patterns longest-first

**PHPDoc**: `@see` PostgreSQL docs, `@since X.Y` (check GitHub for next release — never guess), `@example` DQL usage.

## 3. Create tests

**Unit test** in `tests/Unit/.../Functions/{Group}/`. Read existing tests in the same directory to match patterns.

**Integration test** in `tests/Integration/.../Functions/{Group}/`. Check if a group-specific `TestCase` exists in that directory — it registers the DQL functions via `getStringFunctions()`. If you're adding a function to an existing group, extend that TestCase. If creating a new group:
- Create `tests/Integration/.../Functions/{Group}/TestCase` extending the base integration TestCase
- Override `getStringFunctions()` to register the new functions
- If the group operates on a data type that has no fixture entity, create one in `fixtures/MartinGeorgiev/Doctrine/Entity/`

Integration test method naming and structure:
- At least 2 tests per function: one with literal(s), one with entity property/properties
- Method names use **snake_case**. Take the verb from the table in `.ai-tools/rules/test-naming-patterns.md` (`returns_*` fits most functions), and use the same verb and subject in both tests
- End the name with the source: `_from_a_literal` / `_from_literals`, `_from_an_entity_field` / `_from_entity_fields`. A test for another arity ends in `_with_<argument>` instead (see `.ai-tools/rules/testing-and-iteration.md`)
- Keep exact test data out of method names: `returns_the_greatest_common_divisor_from_numeric_literals`, not `returns_the_greatest_common_divisor_of_twelve_and_eight`
- Assert exact expected values for deterministic functions — use `assertEquals`, `assertSame`, or `assertEqualsWithDelta` (for confirmed unreliable floats). Use `assertNotNull` only for truly non-deterministic functions (RANDOM, RANDOM_NORMAL).
- Don't add extra tests for edge cases — but the tests you do write must assert precise results
- For optional-arg functions: test each distinct arity

Use existing fixture data, filter by specific IDs. PostGIS results are WKB hex — assert via measurement/comparison functions.

## 4. Update documentation

These are NOT auto-generated — agents must update them manually (check last 3-4 releases for scope):
- `README.md` — only for the first function from a new PostgreSQL extension: add a bullet under `### Functions`
- `docs/AVAILABLE-FUNCTIONS-AND-OPERATORS.md` — add to the function index and quick reference
- Group-specific doc if one exists (e.g., `docs/NETWORK-FUNCTIONS.md`, `docs/SPATIAL-FUNCTIONS-AND-OPERATORS.md`, `docs/ARRAY-AND-JSON-FUNCTIONS.md`, `docs/DATE-AND-RANGE-FUNCTIONS.md`, `docs/TEXT-AND-PATTERN-FUNCTIONS.md`, `docs/MATHEMATICAL-FUNCTIONS.md`)
- `docs/INTEGRATING-WITH-DOCTRINE.md` — add `addCustomStringFunction()` registration
- `docs/INTEGRATING-WITH-SYMFONY.md` — add YAML config registration
- `docs/INTEGRATING-WITH-LARAVEL.md` — add PHP array config registration
- If this is a brand new function group: create a new doc in `docs/`, link it from `docs/AVAILABLE-FUNCTIONS-AND-OPERATORS.md` and `README.md`

Read each doc before editing to match the existing format.

## 5. Verify

1. `./bin/phpstan analyse --configuration=ci/phpstan/config.neon <new-src-files> --memory-limit=512M`
2. `./bin/phpunit --filter "{FunctionName}Test" --configuration ci/phpunit/config-unit.xml`

Max 3 attempts before asking for guidance.
