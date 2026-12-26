<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="docs/assets/logo-dark.svg">
    <img src="docs/assets/logo.svg" alt="" width="96" height="96">
  </picture>
</p>

<h1 align="center">PostgreSQL for Doctrine</h1>

<p align="center">Enhances Doctrine with PostgreSQL-specific features and functions. Supports PHP 8.3+, PostgreSQL 9.4+, PostGIS 3.4+.</p>

<p align="center"><a href="https://postgresql-for-doctrine.dev">Documentation at postgresql-for-doctrine.dev</a></p>

<p align="center">
  <a href="https://coveralls.io/github/martin-georgiev/postgresql-for-doctrine?branch=main"><img src="https://coveralls.io/repos/github/martin-georgiev/postgresql-for-doctrine/badge.svg?branch=main" alt="Coverage Status"></a>
  <a href="https://packagist.org/packages/martin-georgiev/postgresql-for-doctrine"><img src="https://poser.pugx.org/martin-georgiev/postgresql-for-doctrine/version" alt="Latest Stable Version"></a>
  <a href="https://packagist.org/packages/martin-georgiev/postgresql-for-doctrine"><img src="https://poser.pugx.org/martin-georgiev/postgresql-for-doctrine/downloads" alt="Total Downloads"></a>
  <a href="https://packagist.org/packages/martin-georgiev/postgresql-for-doctrine"><img src="https://poser.pugx.org/martin-georgiev/postgresql-for-doctrine/d/monthly" alt="Monthly Downloads"></a>
</p>

## Quick Start

```php
use Doctrine\DBAL\Types\Type as DoctrineType;
use Doctrine\ORM\Mapping as ORM;
use MartinGeorgiev\Doctrine\DBAL\Type;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\NumericRange;

// Register types with Doctrine
// DBAL 4.3+ ships its own jsonb type, which, unlike this one, reads integers beyond PHP_INT_MAX as floats and writes 1.0 instead of 1
if (DoctrineType::hasType('jsonb')) {
    DoctrineType::overrideType('jsonb', "MartinGeorgiev\\Doctrine\\DBAL\\Types\\Jsonb");
} else {
    DoctrineType::addType('jsonb', "MartinGeorgiev\\Doctrine\\DBAL\\Types\\Jsonb");
}
DoctrineType::addType('text[]', "MartinGeorgiev\\Doctrine\\DBAL\\Types\\TextArray");
DoctrineType::addType('numrange', "MartinGeorgiev\\Doctrine\\DBAL\\Types\\NumRange");

// Use in your Doctrine entities
#[ORM\Column(type: Type::JSONB)]
private array $data;

#[ORM\Column(type: Type::TEXT_ARRAY)]
private array $tags;

#[ORM\Column(type: Type::NUMRANGE)]
private NumericRange $priceRange;

// Use in DQL
$query = $em->createQuery('
    SELECT e
    FROM App\Entity\Post e
    WHERE CONTAINS(e.tags, ARRAY(:tags)) = TRUE
    AND JSON_GET_FIELD(e.data, :field) = :value
');
```

## 🌍 Used by

From government platforms to open-source products, public codebases that depend, or have depended, on this library include:

- [Dutch Ministry of Health, Welfare and Sport](https://github.com/minvws/nl-rdo-woo-web/blob/c88ac22e6a7b2a8fc04625432baa850551f19f25/composer.json#L38) - publishing government documents under the Open Government Act
- [French Ministry for Ecological Transition](https://github.com/MTES-MCT/dialog/blob/ba1fb6532435324dbaa7a1048404d312900a6047/composer.json#L21) - DiaLog, digitising road traffic regulations
- [French Ministry of Justice](https://github.com/betagouv/mon-indemnisation-justice/blob/ae265bca15177bcac9d28fc619cbb3c32ce19be3/backend/composer.json#L25) - compensation claims platform built with beta.gouv.fr
- [CoopCycle](https://github.com/coopcycle/coopcycle-web/blob/6885d9afe9c29fbaa61eaaa0d9dfddc6e99fe68d/composer.json#L103) - logistics for bike delivery cooperatives
- [Mbin](https://github.com/MbinOrg/mbin/blob/0ac5d4f226d9e194d472100042e91e7a839c8a43/composer.json#L48) - federated content aggregation and microblogging
- [Phrasea](https://github.com/alchemy-fr/phrasea/blob/916182080241e1d9df2a13253cc2c9ae3184908b/databox/api/composer.json#L195) by Alchemy - digital asset management

Many more projects, public and private, rely on it across the PHP web.

## 🚀 Features Highlight

### Data Types
- **Array Types**
  - Integer arrays (`int[]`, `smallint[]`, `bigint[]`)
  - Float arrays (`real[]`, `double precision[]`)
  - Text arrays (`text[]`)
  - Boolean arrays (`bool[]`)
  - JSONB arrays (`jsonb[]`)
- **Binary Types**
  - Raw binary data (`bytea`, `bytea[]`)
- **Bit String Types**
  - Fixed-length bit strings (`bit`, `bit[]`)
  - Variable-length bit strings (`bit varying`, `bit varying[]`)
- **JSON Types**
  - Native JSONB support
  - JSON field operations
  - JSON construction and manipulation
- **Network Types**
  - IP addresses (`inet`, `inet[]`)
  - Network CIDR notation (`cidr`, `cidr[]`)
  - MAC addresses (`macaddr`, `macaddr[]`, `macaddr8`, `macaddr8[]`)
- **Geometric Types**
  - Box (`box`, `box[]`)
  - Circle (`circle`, `circle[]`)
  - Line (`line`, `line[]`)
  - Line segment (`lseg`, `lseg[]`)
  - Path (`path`, `path[]`)
  - Point (`point`, `point[]`)
  - Polygon (`polygon`, `polygon[]`)
  - [PostGIS](https://postgis.net/docs/) Geometry (`geometry`, `geometry[]`)
  - PostGIS Geography (`geography`, `geography[]`)
- **Range Types**
  - Date and time ranges (`daterange`, `daterange[]`, `tsrange`, `tsrange[]`, `tstzrange`, `tstzrange[]`)
  - Numeric ranges (`numrange`, `numrange[]`, `int4range`, `int4range[]`, `int8range`, `int8range[]`)
  - Multiranges (`datemultirange`, `datemultirange[]`, `int4multirange`, `int4multirange[]`, `int8multirange`, `int8multirange[]`, `nummultirange`, `nummultirange[]`, `tsmultirange`, `tsmultirange[]`, `tstzmultirange`, `tstzmultirange[]`)
- **Date and Time Types**
  - Arrays (`date[]`, `timestamp[]`, `timestamptz[]`)
  - Time durations with `DateInterval` support (`interval`, `interval[]`)
  - String-represented time with timezone (`timetz`, `timetz[]`)
- **Text Search Types**
  - Full-text search document (`tsvector`, `tsvector[]`)
  - Full-text search query (`tsquery`, `tsquery[]`)
- **Case-Insensitive Text Types** (requires [citext](https://www.postgresql.org/docs/18/citext.html) extension)
  - Case-insensitive text (`citext`, `citext[]`)
- **ULID Types** (requires [pgx_ulid](https://github.com/pksunkara/pgx_ulid) extension)
  - Sortable, timestamp-prefixed identifiers (`ulid`, `ulid[]`)
- **Key-Value Types** (requires [hstore](https://www.postgresql.org/docs/18/hstore.html) extension)
  - Key-value store (`hstore`, `hstore[]`)
- **Monetary Types**
  - Currency amounts (`money`, `money[]`)
- **XML Types**
  - Native XML document storage (`xml`, `xml[]`)
- **Hierarchical Types**
  - [Label-tree data](https://www.postgresql.org/docs/18/ltree.html) (`ltree`, `ltree[]`)
- **Vector Types** (requires [pgvector](https://github.com/pgvector/pgvector) extension)
  - Fixed-dimension float vector (`vector`)
  - Half-precision float vector (`halfvec`)
  - Sparse vector (`sparsevec`)
- **Enum Types**
  - User-defined PostgreSQL enum types [via `Enum` base class](docs/ENUM-TYPE.md)
- **Composite Types**
  - User-defined PostgreSQL composite (row) types [via `Composite` base class](docs/COMPOSITE-TYPE.md)
  - Access fields from [user-defined composite types](https://www.postgresql.org/docs/17/rowtypes.html) via `COMPOSITE_FIELD()` function

### PostgreSQL Operators
- **Array Operations**
  - Contains (`@>`)
  - Is contained by (`<@`)
  - Overlaps (`&&`)
  - Array aggregation with ordering
- **JSON Operations**
  - Field access (`->`, `->>`)
  - Path operations (`#>`, `#>>`)
  - JSON containment and existence operators
- **Range Operations**
  - Containment checks (in PHP value objects and for DQL queries with `@>` and `<@`)
  - Overlaps (`&&`)
- **PostGIS Spatial Operations**
  - Bounding box relationships (`<<`, `>>`, `&<`, `&>`, `|&>`, `&<|`, `<<|`, `|>>`)
  - Spatial containment (`@`, `~`)
  - Distance calculations (`<->`, `<#>`, `<<->>`, `|=|`)
  - N-dimensional operations (`&&&`)

### Functions
- **Text Search**
  - Full text search (`to_tsvector`, `to_tsquery`)
  - Pattern matching (`ilike`, `similar to`)
  - Regular expressions
  - String manipulation (`ascii`, `btrim`, `char_length`, `chr`, `decode`, `encode`, `initcap`, `lpad`, `ltrim`, `octet_length`, `quote_ident`, `quote_literal`, `quote_nullable`, `rpad`, `rtrim`, `strpos`, `translate`)
  - Trigram similarity (`similarity`, `word_similarity`, `strict_word_similarity`) (requires [pg_trgm](https://www.postgresql.org/docs/18/pgtrgm.html) extension)
  - **Hashing & Checksum** (`md5`, `sha224`, `sha256`, `sha384`, `sha512`, `crc32`, `crc32c`, `reverse` for bytea)
- **Array Functions**
  - Generic array aggregation and manipulation (`array_agg`, `array_append`, `array_prepend`, `array_remove`, `array_replace`, `array_shuffle`)
  - Array dimensions and length
  - Special aggregates (`any_value`)
- **JSON Functions**
  - JSON construction (`json_build_object`, `jsonb_build_object`)
  - JSON manipulation and transformation
  - Row to JSON (`row_to_json`, `row`)
- **Date Functions**
  - Current timestamp functions (`clock_timestamp`, `statement_timestamp`, `transaction_timestamp`)
  - Interval adjustment (`justify_days`, `justify_hours`, `justify_interval`)
- **Aggregate Functions**
  - Aggregation with ordering and distinct (`array_agg`, `json_agg`, `jsonb_agg`)
  - Conditional aggregation with `FILTER (WHERE ...)` on any aggregate
  - Statistical aggregates (`bool_and`, `bool_or`, `every`, `bit_and`, `bit_or`, `bit_xor`, `stddev`, `stddev_pop`, `var_pop`, `variance`, `corr`, `covar_pop`, `covar_samp`)
  - Ordered-set aggregates with `WITHIN GROUP (ORDER BY ...)` (`percentile_cont`, `percentile_disc`, `mode`)
  - Special aggregates (`any_value`, `xmlagg`)
- **Window Functions**
  - Any aggregate over a window with `OVER`, including `PARTITION BY`, `ORDER BY` and `ROWS`, `RANGE` and `GROUPS` frame clauses
  - Ranking (`row_number`, `rank`, `dense_rank`, `percent_rank`, `cume_dist`, `ntile`)
  - Value (`lag`, `lead`, `first_value`, `last_value`, `nth_value`)
- **Hstore Functions** (requires [hstore](https://www.postgresql.org/docs/18/hstore.html) extension)
  - Key and value extraction (`akeys`, `avals`, `skeys`, `svals`)
  - Key inspection (`defined`)
  - Key deletion (`delete`)
  - JSON conversion (`hstore_to_json`, `hstore_to_json_loose`)
- **XML Functions**
  - XML aggregation, construction, manipulation, validation (`xmlagg`, `xmlcomment`, `xmlconcat`, `xml_is_well_formed`)
  - XPath querying (`xpath`, `xpath_exists`)
- **Mathematical/Arithmetic Functions**
  - Trigonometric functions (`sin`, `cos`, `tan`, `asin`, `acos`, `atan`, degree variants)
  - Hyperbolic functions (`sinh`, `cosh`, `tanh`, `asinh`, `acosh`, `atanh`)
  - Number theory functions (`gcd`, `lcm`, `factorial`, `div`)
  - Statistical functions (`erf`, `erfc`, `random_normal`)
- **Range Functions**
  - Range construction (`daterange`, `int4range`, `int8range`, `numrange`, `tsrange`, `tstzrange`)
  - Range aggregation (`range_agg`, `range_intersect_agg`)
- **Utility Functions**
  - Type casting (`cast`)
  - Data formatting (`to_char`, `to_number`)
  - UUID generation and inspection (`uuidv4`, `uuidv7`, `uuid_extract_timestamp`, `uuid_extract_version`)
- **Vector Distance Functions** (requires [pgvector](https://github.com/pgvector/pgvector) extension)
  - Distance and similarity (`l2_distance`, `cosine_distance`, `inner_product`)

Full documentation, also published at [postgresql-for-doctrine.dev](https://postgresql-for-doctrine.dev):
- [Getting started](docs/GETTING-STARTED.md) - From install to a first query
- [Available Types](docs/AVAILABLE-TYPES.md)
- [Value Objects for Range Types](docs/RANGE-TYPES.md)
- [PostgreSQL ltree Types](docs/LTREE-TYPE.md)
- [Infinity Values](docs/INFINITY.md)
- [Writing DQL](docs/WRITING-DQL.md) - How PostgreSQL syntax is written in DQL
- [Available Functions and Operators](docs/AVAILABLE-FUNCTIONS-AND-OPERATORS.md) - Overview and cross-references
  - [Array and JSON Functions](docs/ARRAY-AND-JSON-FUNCTIONS.md)
  - [PostGIS Spatial Functions](docs/SPATIAL-FUNCTIONS-AND-OPERATORS.md)
  - [Text and Pattern Functions](docs/TEXT-AND-PATTERN-FUNCTIONS.md)
  - [Date and Range Functions](docs/DATE-AND-RANGE-FUNCTIONS.md)
  - [Mathematical and statistical functions](docs/MATHEMATICAL-FUNCTIONS.md)
  - [Utility Functions](docs/UTILITY-FUNCTIONS.md)
  - [XML Functions](docs/XML-FUNCTIONS.md)
  - [Window Functions](docs/WINDOW-FUNCTIONS.md)
  - [Network Address Functions](docs/NETWORK-FUNCTIONS.md)
- [Examples](docs/USE-CASES-AND-EXAMPLES.md)
- [PostGIS geometry and geography](docs/POSTGIS-GEOMETRY-AND-GEOGRAPHY.md)
- [Geometry Arrays](docs/GEOMETRY-ARRAYS.md)
- [Troubleshooting](docs/TROUBLESHOOTING.md) - Common errors, by the message you see

## 📦 Installation

```bash
composer require martin-georgiev/postgresql-for-doctrine
```

Then follow [Getting started](docs/GETTING-STARTED.md) to register a type and a function and run a first query.

## 🔧 Integration Guides

- [Symfony setup](docs/INTEGRATING-WITH-SYMFONY.md)
- [Laravel setup](docs/INTEGRATING-WITH-LARAVEL.md)
- [Doctrine setup](docs/INTEGRATING-WITH-DOCTRINE.md)

## 💡 Usage Examples
See our [Examples](docs/USE-CASES-AND-EXAMPLES.md) for detailed code samples.

## 🧪 Testing

### Unit Tests
```bash
composer run-unit-tests
```

### PostgreSQL Integration Tests
We also provide integration tests that run against a real PostgreSQL database with PostGIS:

```bash
# Start PostgreSQL with PostGIS using Docker Compose
docker compose up -d

# Run integration tests
composer run-integration-tests

# Stop PostgreSQL
docker compose down -v
```

See [tests/Integration/README.md](tests/Integration/README.md) for more details.

## 📣 Mentioned by

- Andreas Braun of MongoDB used it in PostgreSQL and Doctrine examples in the "Abstraction Attraction: How ORMs Shape and Limit Our Thinking" talk at SymfonyLive Berlin 2026
- A [SymfonyCon Lisbon 2018 talk](https://speakerdeck.com/llaakkkk/what-ive-learnt-after-starting-to-work-with-symfony-and-postgresql) by Lena Kirichok compares it with other packages
- [PostHog](https://github.com/PostHog/posthog/blob/91bf421c3992a75773e7b2a5194978f76b57fa22/products/warehouse_sources/backend/temporal/data_imports/sources/postgres/source.py#L755) and [Specfy stack-analyser](https://github.com/specfy/stack-analyser/blob/14b97f27855679ec02bfae28ed8aa2af03704547/src/rules/db/postgres.ts#L29) list it among the packages that signal PostgreSQL use
- [jsor/doctrine-postgis](https://github.com/jsor/doctrine-postgis/blob/87f6c34787b1a62ea2e7a7a213103e1b29044753/docs/symfony.md?plain=1#L111) points to it for real database types
- [awesome-doctrine](https://github.com/biberlabs/awesome-doctrine/blob/6a6df506f406e5950f5fa3e5bbf975ba03cb6c6c/README.md?plain=1#L81) lists it

## ⭐ Support the Project

### 💖 GitHub Sponsors
If you find this package useful for your projects, please consider [sponsoring the development via GitHub Sponsors](https://github.com/sponsors/martin-georgiev). Your support helps maintain this package, create new features, and improve documentation.

Benefits of sponsoring:
- Priority support for issues and feature requests
- Direct access to the maintainer
- Help sustain open-source development

### Other Ways to Help
- Star the repository
- [Report issues](https://github.com/martin-georgiev/postgresql-for-doctrine/issues)
- [Contribute](docs/CONTRIBUTING.md) with code or documentation
- Share the project with others

## 📝 License
This package is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.

## ⚡️ Powered by
<a href="https://jb.gg/OpenSource/">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://resources.jetbrains.com/storage/products/company/brand/logos/jetbrains.svg">
    <img src="https://resources.jetbrains.com/storage/products/company/brand/logos/jetbrains.svg" alt="JetBrains" height="20">
  </picture>
</a>
