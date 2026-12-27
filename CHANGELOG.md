# Changelog

## [5.0.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.12.0...v5.0.0) (2026-12-27)


### ⚠ BREAKING CHANGES

* remove `WktSpatialData::fromWkt()` and unused exception factories ([#949](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/949))
* reject a range of another type in a multirange ([#944](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/944))
* reject a range of another type instead of saving it changed ([#941](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/941))
* reject values that were silently saved as something else ([#935](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/935))
* keep a copy of the dates a range is created with ([#943](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/943))
* modernize the project with PHP 8.3 features ([#903](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/903))
* drop support for PHP 8.2 ([#904](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/904))

### Features

* Add a helper that describes a rejected value without dumping its contents ([#937](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/937)) ([c4b5246](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c4b5246ad20330551f6e300d5a42f57f50a7f40c))
* Add the PostGIS window functions for clustering and coverages ([#950](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/950)) ([a6a249f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/a6a249f0a367a5ce37c84b8b828cf641588911e8))
* Drop support for PHP 8.2 ([#904](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/904)) ([cc555ad](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/cc555add77c2afc09f5f8591e332e91851849387))
* Modernize the project with PHP 8.3 features ([#903](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/903)) ([9c9b9a8](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9c9b9a81a77075841d52110c5906f83f76e4f4c5))
* Support the aggregate forms of `ST_COLLECT`, `ST_MAKELINE` and `ST_UNION` ([#951](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/951)) ([20c29ff](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/20c29ffdaff147fa815eb8181ee012336ca069da))


### Bug Fixes

* Build the requested year and month in DateRange factories ([#942](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/942)) ([ee7006d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/ee7006dfe0a9083751b778c76f7b01819e389f6a))
* Keep a copy of the dates a range is created with ([#943](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/943)) ([0229eee](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/0229eee39d4ebf6cffb509bef690a060824a316c))
* Keep the composite exception when a field name contains a percent sign ([#939](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/939)) ([f06364c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/f06364cc3593fecb91a0be301f7685ea2efbb2c3))
* Limit the length of rejected text in exception messages ([#940](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/940)) ([a4df424](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/a4df4240be5a5fb955490c118df9fd101d214a98))
* Name a rejected date by its class when it cannot be formatted ([#938](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/938)) ([8a08dfd](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/8a08dfd4f75e003ebd63325a6a3ed5be9a7060df))
* Name rejected objects by class in exception messages instead of dumping them ([#936](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/936)) ([17f592e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/17f592e1af0d8dce32809ac71870fa4f9cefc12b))
* Reject a range of another type in a multirange ([#944](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/944)) ([d0ae44a](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/d0ae44a020964908a36aaa46c68908efc319e082))
* Reject a range of another type instead of saving it changed ([#941](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/941)) ([9d0fc8d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9d0fc8d32e8006d95d4bf9405443cf5b0a0e6a25))
* Reject an integer array item that ends in a newline ([#947](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/947)) ([cc71eca](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/cc71ecaca956cb6fce440cc4f338818828f3e9a1))
* Reject values that were silently saved as something else ([#935](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/935)) ([8bb756c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/8bb756ca15dc99326f42a59cb21bea7260976df8))


### Performance Improvements

* Read and write numeric arrays and `numrange` with less work per value ([#946](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/946)) ([4bd79e0](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/4bd79e09b42cd6068bda04a89ca6e9ae3b07697a))


### Code Refactoring

* Decide per call whether an overloaded function can be an aggregate ([#952](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/952)) ([a6da445](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/a6da4450275ad89cd8dcc1425630b316cd2a1a4f))
* Remove `WktSpatialData::fromWkt()` and unused exception factories ([#949](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/949)) ([7a31702](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/7a3170256627f7b6887ab2e7f81eb390f840b98c))

## [4.12.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.11.0...v4.12.0) (2026-12-22)


### Features

* Add support for `NUM_NULLS()` ([#914](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/914)) ([c9d768f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c9d768f2204b247ac54a6064b537acdd94215824))
* Add support for `RANGE_MERGE()` and the range adjacency operator ([#917](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/917)) ([2777fd7](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/2777fd70605e93e68cbe149a7dfabbb57a5f6b21))
* Add support for `REPLACE()` ([#919](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/919)) ([cd12a9f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/cd12a9f5085b420399f204c4cd7c1d83289ac5bf))
* Add support for `XMLELEMENT()` and `XMLFOREST()` ([#911](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/911)) ([99e251d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/99e251d0e60245ea5eca9c552c6916fc4211376d))
* Add support for deleting `jsonb` keys through `DELETE_KEY()` ([#913](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/913)) ([9351dc9](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9351dc9b4602b2269209c37b095ceb0099fa8534))
* Add support for more PostGIS functions (`ST_AsBinary`, `ST_DistanceSphere`, `ST_Extent`, `ST_GeoHash`, `ST_IsSimple`, `ST_SnapToGrid`, `ST_XMin` to `ST_ZMax`) ([#920](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/920)) ([9080d85](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9080d85d594f8cedc8603f708b17e6d19d63ab74))
* Add support for the `inet` operators `<<=` and `>>=` ([#912](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/912)) ([0b4a0c7](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/0b4a0c7110f06258db56c66a016884906c55b554))
* Add support for the range tests (`ISEMPTY()`, `LOWER_INC()`, `UPPER_INC()`, `LOWER_INF()`, `UPPER_INF()`) ([#918](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/918)) ([846bd5b](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/846bd5bfeb23e00043ceafab6d4540c684fe2ff5))
* Add support for the remaining pgvector distances (`NEGATIVE_INNER_PRODUCT()`, `L1_DISTANCE()`, `HAMMING_DISTANCE()`, `JACCARD_DISTANCE()`) ([#910](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/910)) ([ea6dd30](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/ea6dd306ef482d7f8e570a5ce58c12dab6146876))
* Support `NULLS FIRST` and `NULLS LAST` in the `ORDER BY` of aggregates and window functions ([#909](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/909)) ([84587fa](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/84587fa3fffcea4159ff3aed701eda6f93aaea4a))


### Performance Improvements

* Let `ORDER BY` on `COSINE_DISTANCE()` and `L2_DISTANCE()` use a vector index ([#908](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/908)) ([7c8653c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/7c8653c3ae9acba4ba5cde14681f2fdafe41482a))


### Code Refactoring

* Keep in one trait the matching of keywords that DQL does not know ([#907](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/907)) ([87d56d1](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/87d56d1d90cf5af8f4f65eaf2b51d412a8d7bb0f))

## [4.11.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.10.1...v4.11.0) (2026-11-20)


### Features

* Add support for PHP 8.6 ([#892](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/892)) ([5688ee8](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/5688ee8294b5a0fe0ce505b567824f807f031b23))


### Bug Fixes

* Declare integer elements as accepted by the `Sparsevec` value object ([#897](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/897)) ([c7c47c8](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c7c47c827393b446136388287fa249beab2c1177))

## [4.10.1](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.10.0...v4.10.1) (2026-10-24)


### Bug Fixes

* Keep `Infinity` and `NaN` in composite float fields ([#875](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/875)) ([ed4409f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/ed4409f0389a6487d8c9263b3929466152940950))
* Keep every digit of a `NUMRANGE` bound ([#873](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/873)) ([a529e77](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/a529e7771e6400136f85eba22ea4a974be302f95))
* Keep every microsecond when reading an `INTERVAL` ([#872](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/872)) ([440f9ec](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/440f9ec5c1193a99c3153f7d3cd87c723bc41969))
* Order `TSRANGE` bounds by the wall clock they are written with ([#879](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/879)) ([83e733d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/83e733d4ad179988ff6a703739438c78abe315ed))
* Read a `PATH` or `POLYGON` with thousands of points ([#881](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/881)) ([cd1d950](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/cd1d9505c4e810aff4170a82643724f89f847772))
* Read an `HSTORE` value longer than 8 KB ([#880](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/880)) ([c74370f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c74370f3e2f85b967528ef0256522daec7098a79))
* Read an empty `BYTEA`, `BIT VARYING`, `XML` or enum value as itself, not as null ([#874](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/874)) ([bf0d8ae](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/bf0d8ae0ccfa13bf1f95bd22cdf18bd3fc69c5d0))
* Read any `XML` value and accept fragments on write ([#884](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/884)) ([c24039d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c24039d7a9769154d95542c820ad6df6ede2b96d))


### Performance Improvements

* Read array literals a run of characters at a time ([#883](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/883)) ([b946280](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/b9462801ba22d71bb21e7ca7c73771e597ef75bd))
* Read escape-heavy array items without stepping through each backslash ([#885](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/885)) ([88897e9](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/88897e9c75ee186bb2f0dd973451828cbf6fff9d))
* Reject a long invalid `REAL[]` or `DOUBLE PRECISION[]` item in linear time ([#877](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/877)) ([9e33813](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9e3381323eb86757e35bd50a619172a83bcb309a))
* Turn away a non-IPv4 value before stripping leading zeros ([#882](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/882)) ([095d8b9](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/095d8b92329de62a79f6b5e8a89ea1d3ebb5e485))


### Code Refactoring

* Mark the classes users never reach directly as `[@internal](https://github.com/internal)` ([#878](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/878)) ([a23badb](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/a23badb38741acaf18cd3c92220fb41323995049))

## [4.10.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.9.0...v4.10.0) (2026-10-23)


### Features

* Accept a minimum and a maximum in `RANDOM()` ([#857](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/857)) ([95a8339](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/95a8339fc581626ec7e22406adab724c2711328f))
* Accept the descending and nulls-first flags in `ARRAY_SORT()` ([#863](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/863)) ([64bb7d0](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/64bb7d0f57f400fc80eda5f9a891a551498ff401))
* Add support for `BIT_COUNT()` ([#869](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/869)) ([9c4d49d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9c4d49dd7430c0c31542d800efa658efb89d3a50))
* Add support for `ERROR_ON_NULL()` ([#859](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/859)) ([3018bc2](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/3018bc2e383f6f290205e5877239f50cc14aa8dc))
* Add support for `JSON()` ([#870](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/870)) ([23a2c1e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/23a2c1ee62c29a64ea28667f5628fd87a0b2164b))
* Add support for `MAKE_INTERVAL()` ([#867](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/867)) ([59dff8d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/59dff8d26c631be3f9737c4d66d076be2db5a1f2))
* Add support for `PG_INPUT_IS_VALID()` ([#864](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/864)) ([886204e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/886204ef847bcfc6b633b1aa2e284609b25c4962))
* Add support for `RANGE_MINUS_MULTI()` and `MULTIRANGE_MINUS_MULTI()` ([#858](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/858)) ([6a3650b](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/6a3650b4ee467de4ab1a9dc26f6446b1e1cca31a))
* Add support for `REGEXP_SPLIT_TO_ARRAY()` ([#866](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/866)) ([c11e588](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c11e588ed220cb83ee77199ed49adcf133a8f54a))
* Add support for `TO_HEX()`, `TO_BIN()` and `TO_OCT()` ([#865](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/865)) ([85891ea](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/85891ea2a6541d29d332ec18e22a8de7f9c99132))
* Add support for `TRIM_ARRAY()` ([#868](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/868)) ([798cf4e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/798cf4eb958f810d8072e2d3b52defdd443494be))
* Add support for `XMLSERIALIZE()` ([#871](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/871)) ([04cd522](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/04cd52259c58ca9ae7f9aabe7ae1c595ca60b8c1))
* Support `IGNORE NULLS` and `RESPECT NULLS` after the window value functions ([#856](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/856)) ([5daa2d8](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/5daa2d85971312fc693de75daeee5ebd517c31e1))

## [4.9.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.8.1...v4.9.0) (2026-09-28)


### Features

* Add PostGIS geometry validation and repair functions through `ST_MakeValid` and `ST_IsValidReason` ([#772](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/772)) ([ee07212](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/ee07212e86c4667b2a0dd5eb6da8c15681ab1226))
* Add PostGIS OGC element accessors ([#775](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/775)) ([13585e8](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/13585e86b237964bcb7c27853962c0599bd065df))
* Add PostGIS WKT and EWKT text conversion functions ([#773](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/773)) ([63d3f61](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/63d3f6130901afca9ce789ac44cd622b675e3c5b))
* Add support for `geometry_type` and `srid` options to `geometry[]` and `geography[]` ([#824](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/824)) ([ad8bda5](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/ad8bda5742aedad64d214fc24c162487e3342439))
* Add support for the aggregate `FILTER` clause ([#792](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/792)) ([f98c93d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/f98c93d47f8a249572f9ca7906b0b29d3b1c57b0))
* Add support for the ordered-set aggregates (`MODE()`, `PERCENTILE_DISC()`, `PERCENTILE_CONT()`) ([#793](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/793)) ([8c0c8fd](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/8c0c8fd605b4e164ec6c742cf67a69378172597c))
* Add support for the ranking window functions (`ROW_NUMBER`, `RANK`, `DENSE_RANK`, `PERCENT_RANK`, `CUME_DIST`, `NTILE`) ([#799](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/799)) ([e6188f5](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/e6188f57b2a45a6b78192cafeaa35f831cfcefbd))
* Add support for the value window functions (`LAG`, `LEAD`, `FIRST_VALUE`, `LAST_VALUE`, `NTH_VALUE`) ([#800](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/800)) ([e0f978c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/e0f978c7f2d23ffb640a940e07678255d761a548))
* Add support for window functions through `OVER` ([#798](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/798)) ([4209935](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/4209935aa40e2ba5e65830ea94712ac129b9681f))
* Let `WktSpatialData` parse under the same-named `fromString` method like every other value object ([#767](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/767)) ([5a95db7](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/5a95db703eb6d7fed9e0527aed67a11285a397db))
* Value objects throw their own exception ([#752](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/752)) ([a50c9db](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/a50c9db03caae262c3d62e9c97bd9788f048737b))


### Bug Fixes

* Accept `LCA` with an array of paths ([#850](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/850)) ([d02ccf8](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/d02ccf85d28d65e710ad6c632b4faa4ebe5923e0))
* Accept `ST_COLLECTIONEXTRACT` with only a geometry ([#846](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/846)) ([131da97](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/131da977d6802ba3775d8f9364412ac6a3c88bf9))
* Accept `ST_SCALE` with a geometry factor ([#847](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/847)) ([d973e71](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/d973e717ea2f698ca3a6973cb00630a3d0086a5b))
* Accept `ST_SUBDIVIDE` with only a geometry ([#845](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/845)) ([4981c85](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/4981c859ba3ce2314fdc9f956f3c79ace3bb0092))
* Accept `TO_TIMESTAMP` with a Unix epoch ([#848](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/848)) ([77da8cd](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/77da8cd0d996905e22bb8d7d89d6af142c241830))
* Accept `WIDTH_BUCKET` with an array of thresholds ([#849](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/849)) ([8a5542d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/8a5542df89f4de62692ba6386f539b47a602d4a3))
* Accept a signed number wherever a DQL function takes a numeric argument ([#833](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/833)) ([8f0b9b9](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/8f0b9b934b0679b5d9c573cc5e59912cb424eb1b))
* Accept every real and double precision array item PostgreSQL accepts ([#838](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/838)) ([9ff6c1d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9ff6c1d0a046b7076a624e34aa79dc4fa7e017dc))
* Accept only digits and letter numbers in `lquery` and `ltxtquery` labels ([#840](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/840)) ([bd40ec6](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/bd40ec6d4c7b9e849e10fef662908402bc52f033))
* Keep a fetch-joined collection's order out of an aggregate's `ORDER BY` ([#830](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/830)) ([a9753fa](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/a9753fa7b567b91dfa01b144be72f82a1d2b25ca))
* Keep an empty ltree inside an ltree array ([#829](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/829)) ([df4ad76](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/df4ad76986ec67ab1a2ee4ada504e004fc4d3ae8))
* Keep every decimal when reading geometry and geography columns ([#825](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/825)) ([3370ecd](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/3370ecdb861a1632f4943a62c47b5d425200237c))
* Keep every microsecond of long interval times ([#834](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/834)) ([710b8cf](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/710b8cf9c7980587cf0eb7d0f9dae5525ec76a28))
* Keep every significant digit of floats in composite fields and numeric ranges ([#831](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/831)) ([0fc765f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/0fc765f5c5472f87d3f853059b5f60cc875ab9f6))
* Keep every significant digit of the floats a WKT point is built from ([#853](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/853)) ([b3198c1](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/b3198c1d947798a95b21134fff2b9a969f4257f0))
* Keep the sign of a range bound of positive infinity below or negative infinity above ([#832](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/832)) ([e309d3d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/e309d3d4a53bcf6aecc8e4ddb701533654def505))
* Read and write range bounds with a five-digit year or a BC date ([#836](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/836)) ([2181392](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/218139278addc09adfe1080e467251247ad2d2cb))
* Read geometry and geography arrays through the ORM ([#821](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/821)) ([4771a42](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/4771a42545762e4569fc6b1db48b2f46b869ba21))
* Read geometry and geography columns through the ORM on ORM 2 ([#823](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/823)) ([631e73c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/631e73c1c1574c789ce791637c52133552b94a30))
* Read PostgreSQL arrays whose index does not start at one ([#839](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/839)) ([e0124fa](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/e0124fa1f1416a71625ad9c1fcda2b27552fc7bb))
* Read the glued dimensional modifier spelling in the scalar spatial types ([#827](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/827)) ([6bffe41](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/6bffe417974643876eb03ef73e4b8f2d2756bc02))
* Reject a `DATE_EXTRACT` field that is not a string literal ([#844](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/844)) ([774c638](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/774c638223e7b38209cb5b18729f14956c78cef4))
* Reject a cidr with bits set right of its netmask ([#837](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/837)) ([3d91660](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/3d91660014d8ff850fc31395e5c08418c270eb8e))
* Remove `ND_BOUNDING_BOX_DISTANCE`, whose `<<#>>` operator was never released in a stable PostGIS version ([#813](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/813)) ([1be13d3](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/1be13d33b0c5ba1112dc7763c1b776553ee8fdd9))
* Swap the inverted exception family on some DBAL types ([#781](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/781)) ([7f02b8d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/7f02b8d446c8a28f82befec80685cd24ed6d878e))
* Treat a discrete range with no value between its bounds as empty ([#835](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/835)) ([03cd58a](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/03cd58af4fb1c4839169521aa16464df03c42d2b))
* Write text array and vector floats through PostgresFloat ([#841](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/841)) ([568909a](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/568909a9997c107bda71b7ed84fdc020a7dd7cab))


### Code Refactoring

* Keep PostgreSQL float conversion in one internal Utils class ([#852](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/852)) ([366637e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/366637e07bb0c43fb490028ae60d093eab328732))
* The exception factories follow their own message rule ([#757](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/757)) ([b89c15d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/b89c15dd5a680de7fac9fcbba51786867e329975))
* The value objects throw their own exception family ([#754](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/754)) ([c7b316b](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c7b316bb55f857131c91aa26e2689015148c4326))

## [4.8.1](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.8.0...v4.8.1) (2026-09-21)


### Bug Fixes

* Keep the NULL elements PostgreSQL puts in an integer or float array ([#735](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/735)) ([4e5a3ea](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/4e5a3ead8630eb512052611a3bcbbbfb6fe846d9))
* Read a backslash arriving from PHP the way PostgreSQL's array parser reads it ([#740](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/740)) ([5dfce58](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/5dfce580df0b173fa1251719a1a1c6a01c267f54))
* Reject an hstore literal that is not pairs ([#739](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/739)) ([9d51b92](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9d51b923cc603ffcf2e6d3b01ef9e9e8fb194548))
* Stop a Utils exception escaping from an array type conversion ([#738](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/738)) ([065071c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/065071caf442924fec8bf44754905a3c5480a768))


### Code Refactoring

* Consolidate the ULID validation grammar ([#749](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/749)) ([9084447](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/90844472baab6dd9f82c0501150f8f07cf021dac))
* Consolidate the validation of the optional-last-argument variadic functions ([#748](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/748)) ([f09255f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/f09255f3849f8e7a5f5474da95b830f703eb6897))
* Keep the backslash escaping rule for array items in one place ([#743](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/743)) ([da1a946](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/da1a946cd84d16d6d25f4688b12ddb3c26839ea3))
* Keep the range and multirange array conversion rules in one base per family ([#747](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/747)) ([9a6a4c7](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9a6a4c7da3befafd5974d41174906c00f4f04994))
* Let every exception hook throw ([#751](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/751)) ([597f39f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/597f39fe7ea3642263f7d5ca2ce325ebe2e7fc22))
* Read composite and cube arrays with the shared parser ([#742](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/742)) ([0806d08](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/0806d08079f4216b25e86d1a626a9f244597702d))
* Retire the array parsers that duplicate the shared one ([#737](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/737)) ([4175c2c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/4175c2cb36c68ab91f2157bc3489f3d0dd315b14))
* Write hstore tokens through the escaper ([#746](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/746)) ([692e003](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/692e0030e638a35fcc0b518042e584e5f9841fb6))

## [4.8.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.7.0...v4.8.0) (2026-09-15)


### Features

* **#46:** Add support for arrays of user-defined enum types ([#697](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/697)) ([bfd25bd](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/bfd25bd574ca3d2d11cbf732735977fb5b482dab))
* **#538:** Add support for user-defined composite types ([#690](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/690)) ([04715a4](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/04715a429e3da00b97cacfb41dbf8ca5e3e0d35c))
* **#724:** Add native support for multi-item `geometry[]` and `geography[]` arrays ([#725](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/725)) ([1535593](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/1535593d73701723d473c655e477d16dd4e61f6a))
* Add support for `GEN_RANDOM_UUID()` ([#679](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/679)) ([1602c2d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/1602c2df1e16ae1c7ed22ea4c25f261cccb7456b))
* Add support for `geometry_type` and `srid` column options to PostGIS spatial types ([#683](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/683)) ([ffa7581](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/ffa75815f6d3d04e4f275e1795f16609306dad75))
* Add support for `numeric[]`, `varchar[]`, `time[]` and `json[]` data types ([#678](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/678)) ([168515b](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/168515bd9d604a4713cdbcaa0c1fae8ccead4716))
* Add support for the `cube` data type ([#680](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/680)) ([c9a981f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c9a981fdcc6959e227b1e6792896d2c39bca61a0))
* Add support for the `lquery` and `ltxtquery` data types and the `ltree` match operators ([#681](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/681)) ([2b41e8a](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/2b41e8a4b56c91d60bdb604d8571da4ca7d92e4d))
* Add support for the `ulid` data type via the `pgx_ulid` extension ([#677](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/677)) ([c0d1456](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c0d14569b55d074d92b05a947db36108ec10bda2))
* Add support for the optional shift interval argument of `UUIDV7` ([#675](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/675)) ([31da3ba](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/31da3baf7a70551611c8069877306f8c9db5a625))
* Add support non-finite coordinates in geometric value objects ([#687](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/687)) ([f16c1e0](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/f16c1e052c4d0320ac3a130df10199112e396333))
* Expand the support of date related array data types with handling of infinity and B.C. era formats that PostgreSQL itself produces ([#722](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/722)) ([5ac0362](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/5ac03624dff2f73b1e4640aa168188a80bccece0))
* Improve roundtrip support for NaN values ([#734](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/734)) ([3b57f8f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/3b57f8febf7c2ab19d9211c5005ee158334da69f))
* Parse every interval format PostgreSQL emits ([#716](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/716)) ([62b3677](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/62b367751d15331316f963a3235886923ec68b39))
* Read and write the non-finite values PostgreSQL stores ([#727](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/727)) ([43dd8d3](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/43dd8d3ec8364d3536487a3ef1bf3e4f3426d5be))
* Throw a domain exception for invalid json array input ([#689](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/689)) ([32ab6ae](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/32ab6aec0048280c8f8915e8e9dbb93b91022f2d))


### Bug Fixes

* **#58:** Read back every JSON value that a `jsonb[]` column can hold ([#706](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/706)) ([e9b9538](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/e9b953833e85279e505081e087378f2696020185))
* Collect the ORM layer deptrac was configured to guard ([#723](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/723)) ([fc34753](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/fc34753f0e1cf7682ab328bd9206b3da130fe251))
* Escape DQL string literals reaching emitted SQL ([#721](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/721)) ([11d2a83](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/11d2a8359bd5f9144a73f535451c850eb0e89d12))
* Follow the element type for range infinity spellings ([#733](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/733)) ([00bd4df](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/00bd4df609632033bab181303626219e7dcd272e))
* Keep Utils exceptions within their own namespace and enforce it with deptrac ([#695](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/695)) ([2ec6cdc](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/2ec6cdc0b8976f7106f4a41a54e3da814fd35bbe))
* Let a variadic function fall back to its next node mapping pattern ([#713](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/713)) ([b23c436](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/b23c436dce52a9e9dd0daa892c13af5334f74f9d))
* Pass NULL through variadic functions instead of crashing with a TypeError ([#717](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/717)) ([fc7fc7a](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/fc7fc7a12a0a3c1f1d68e830ad510498b5300a28))
* Preserve item types when reading PostgreSQL string arrays ([#708](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/708)) ([2fdfc76](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/2fdfc763354f3db098c61fbde93926b1ee1f757f))
* Preserve PostgreSQL's full float precision ([#686](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/686)) ([fb32dc4](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/fb32dc4798c033a5619bf2c54bb85c28e72d4fc8))
* Read an empty `hstore` back as an empty map, not null ([#704](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/704)) ([87cde8c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/87cde8cb1b6279d9d2e7bbf2ff1eb89849e6da22))
* Read SQL NULL element in a `bool[]` column as `null` instead of `true` in PHP ([#714](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/714)) ([1bc3e92](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/1bc3e92231819712cafafec96d94e9947121cb40))
* Require `\z` anchors in validation regexes for data types, for which PostgreSQL doesn't support a trailing newline ([#682](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/682)) ([2c2156c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/2c2156c385ef88072b74364df353acede41cdcb4))
* Restore writing a null `jsonb[]` item as a SQL NULL element ([#712](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/712)) ([9b7e36e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9b7e36e7722b6c8d5e9715987a6ef8576a91fbf9))
* Stop rejecting array values that carry a nested-array marker ([#705](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/705)) ([8b71562](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/8b7156266fc4827f193786fca3a89978f58a2c8e))
* Stop rejecting float array values PostgreSQL itself produces ([#701](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/701)) ([337b990](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/337b9900fcf555f8ecf7834ed08928ef344d1f1f))
* Stop the variadic function parser hanging on a malformed argument list ([#703](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/703)) ([bf579d4](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/bf579d4e0203f389e966af5dd66fb94568867a46))
* Support `EMPTY` geometries in `WktSpatialData` ([#719](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/719)) ([00d0b36](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/00d0b362c815f25b76012e0a7507dcc57e3cc8eb))
* Throw a database-direction exception when an array item is rejected on write ([#702](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/702)) ([4bef195](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/4bef1952315c6f98b3d582fdba9e094e60903253))
* Throw the correct exception family from Geometry and Geography conversions ([#720](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/720)) ([cc20f54](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/cc20f54b3d2101dff5000ddaccf3b634b4863372))
* Throw the correct exception family from network type conversions ([#730](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/730)) ([c92feaa](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c92feaa49fd44f5af99d2543275fcdb54eccdf8d))
* Tighten `inet`, `cidr` and `ltree` validators (and their array counter-parts) to match PostgreSQL ([#715](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/715)) ([0c783ee](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/0c783ee17a60ff2beeb76700336a077cfb053e17))


### Code Refactoring

* Align array item exception messages with the documented shape ([#691](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/691)) ([39b5322](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/39b53222ce417ad7af4816730eff508a54fd3b1c))

## [4.7.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.6.0...v4.7.0) (2026-06-29)


### Features

* Widen support of PostGIS functions ([#659](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/659)) ([80a52a0](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/80a52a00590afb0b53b55f8fc638e94886e8952f))

## [4.6.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.5.1...v4.6.0) (2026-05-29)


### Features

* **#46:** Add support for user-defined `enum` DBAL type ([#633](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/633)) ([5869318](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/58693188257e515339ed7be45b93dcd299abfeee))
* Add DQL support for hstore functions ([#647](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/647)) ([1eb895b](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/1eb895b593e1674b4ec04ca37f2579b3cc5182f8))
* Add DQL support for XML functions ([#645](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/645)) ([769329d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/769329d8bd488052d19f018320a439f1209fbcde))
* Add support for `bytea` DBAL type and its array variation ([#630](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/630)) ([bc4324e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/bc4324e93454a5a6d943996c99844aa003099f56))
* Add support for `citext` DBAL type and its array variation ([#640](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/640)) ([bba3af3](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/bba3af37ed5b550ebeb2faf96b17d827eae51299))
* Add support for `hstore` DBAL type and its array variation ([#632](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/632)) ([b6f7c12](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/b6f7c12e4f7004b49f7639b5826f52b1fc6d9d5f))
* Add support for `timetz` DBAL type and its array variation ([#635](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/635)) ([d80419a](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/d80419a4982ca5b433388a21880e782e6f26647b))
* Add support for multirange array DBAL types ([#634](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/634)) ([131a64b](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/131a64b22e77224d46cfbb56ee4a8bcb6c7fabda))
* Add support for range array DBAL types ([#638](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/638)) ([64027d6](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/64027d602ba603c6bf7b201582e54c53d09cfb1b))
* Expand DQL support for date/time utility functions ([#648](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/648)) ([faf1d87](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/faf1d8775cf49abbcc3c6ac24b49bc11b57a1c72))
* Expand DQL support for mathematical functions with more logical and statistical aggregates ([#652](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/652)) ([2524f96](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/2524f968417f55b3d81ce86e0b20a0f612ac9acd))
* Expand DQL support for string manipulation and utility functions ([#651](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/651)) ([5e6b7c5](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/5e6b7c5bad374032725384ccc1a03f3fbf88cf0e))

## [4.5.1](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.5.0...v4.5.1) (2026-04-19)


### Bug Fixes

* **#616:** Add length/dimension support to pgvector types' SQL declaration ([#617](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/617)) ([82583f2](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/82583f2de33779bcc6f0cea3832a6ea62bd0a058))

## [4.5.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.4.0...v4.5.0) (2026-04-05)


### Features

* Add support for `bit` and `bit varying` DBAL types and their array variations ([#608](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/608)) ([9f8fed1](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9f8fed18d8865575687fa3128b998eeb3190bca6))
* Add support for geometric DBAL types (`box`, `circle`, `line`, `lseg`, `path`, `polygon`) and their array variations ([#601](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/601)) ([5e29747](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/5e297473e35f0cd9af789fea2aaea432390227cb))
* Add support for hyperbolic, number theory, statistical and trigonometric DQL functions ([#611](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/611)) ([9a191d0](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9a191d0c65e9c3ca7c654d8dc4628258945b411a))

## [4.4.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.3.0...v4.4.0) (2026-03-21)


### Features

* **#590:** Add support for `GENERATE_SERIES` through the introduction of `GENERATE_NUMERIC_SERIES` and `GENERATE_TIME_SERIES` ([#592](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/592)) ([c1b8b44](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c1b8b444ebd22f7113537734fec16178dc9af071))
* Add support for `AT TIME ZONE` operator as a DQL function (enabling timezone conversion of timestamp values) ([#567](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/567)) ([3ab1d69](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/3ab1d69a5ef1f0552853e6fe331f754b463d0551))
* Add support for `date[]`, `timestamp[]`, and `timestamptz[]` DBAL types ([#597](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/597)) ([989771e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/989771e759144229827675173dfbd04f9e9702e9))
* Add support for `interval[]` DBAL type ([#591](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/591)) ([7fc59d0](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/7fc59d0eae4340a2e42edc05651a67d5d0454cfc))
* Add support for `interval` DBAL type ([#582](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/582)) ([fa71e78](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/fa71e78fb69ce4d45cdfb6e86e332645c6b021e0))
* Add support for `ltree[]` DBAL type ([#595](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/595)) ([29c28ef](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/29c28ef6ee6977d127733aee24557e05130392f3))
* Add support for `money[]` DBAL type ([#588](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/588)) ([84e5163](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/84e51638bdb98146cac2b795c0d2b18a58131cb0))
* Add support for `money` DBAL type ([#577](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/577)) ([95b27a5](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/95b27a516793971acaded03d1c143772a510dcd7))
* Add support for `range_agg` and `range_intersect_agg` ([#573](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/573)) ([c0ca299](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c0ca29971b69c40f39104b2ba738d34d20be7cca))
* Add support for `tsquery[]` DBAL type ([#586](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/586)) ([f25d137](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/f25d13712f1d1febf6a0a744786f72f72137b0fe))
* Add support for `tsvector[]` DBAL type  ([#587](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/587)) ([9d45e7d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9d45e7d80254e1e55e9caec10bb9a67ef264fcc6))
* Add support for `xml[]` DBAL type ([#589](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/589)) ([84bfe50](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/84bfe50b0d8a4f08d5de3901d0140f0649468638))
* Add support for `xml` DBAL type ([#578](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/578)) ([5c9590c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/5c9590c291a233b0b61c0fb8f8fce846e431e405))
* Add support for network address DQL functions ([#574](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/574)) ([46a622f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/46a622f4565ca41e156ba94196f11f5b8eed1853))
* Add support for pg_trgm operators (similarity threshold and distance) ([#572](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/572)) ([103a574](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/103a574e830276f5f020577c703048dca2c3136b))
* Add support for pg_trgm's extension functions (`SIMILARITY`, `STRICT_WORD_SIMILARITYz` and `WORD_SIMILARITY`) ([#571](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/571)) ([9715b70](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9715b70eb408ed4cb9ced0ca66a272fddf003a68))
* Add support for pgvector's extension `HALFVEC` and `SPARSEVEC` types ([#584](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/584)) ([c7d83ae](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c7d83aee128c77466af08ec918c94a7661dcb3d3))
* Add support for pgvector's extension `VECTOR` type and distance functions (`COSINE_DISTANCE`, `INNER_PRODUCT`, `L2_DISTANCE`) ([#570](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/570)) ([43acc91](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/43acc914a4a79c5c2233e9e1ebc599e508300956))
* аdd support for `datemultirange`, `tsmultirange`, and `tstzmultirange` DBAL types ([#575](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/575)) ([fac1ff6](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/fac1ff634accc9604b97ff2278fb542a5a49cb49))


### Bug Fixes

* Align domain exceptions with consistent patterns (parent class, method naming, PHPDoc, message formatting) ([#585](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/585)) ([c7e2d51](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c7e2d51967b00119e4da5389d5d13627cf115bfa))
* Expand the list of supported MAC address formats ([#594](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/594)) ([223649c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/223649cd575f7c35b67b06ac4c411b4ffdf497a7))
* Resolve PHPStan type errors with `mixed` array items ([#583](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/583)) ([c7f2625](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c7f2625b6edd52504df109b77929fa58db906e50))

## [4.3.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.2.0...v4.3.0) (2026-03-01)


### Features

* **#544:** Add support for optional arguments to PostGIS functions (`ST_Buffer`, `ST_Translate`, `ST_Scale`, `ST_Rotate`, `ST_Subdivide`, `ST_CurveToLine`, `ST_Distance`, `ST_Length`, `ST_Area`, `ST_HausdorffDistance`, `ST_FrechetDistance`, `ST_Transform`) ([#549](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/549)) ([c1a6062](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c1a6062443cff89973fc8d4706a8d9523a032045))
* Add support for `int4multirange`, `int8multirange` and `nummultirange` data types ([#555](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/555)) ([8773862](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/877386217cf69334a30b1a5c47915edf9d0730cb))
* Add support for `macaddr8` and `macaddr8[]` data types ([#554](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/554)) ([af6678e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/af6678e2b61d4bec11b128ab32bf12410aef0fb7))
* Add support for `tsvector` and `tsquery` data types ([#553](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/553)) ([d45bbd8](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/d45bbd81dcab059a64fb69f7debe45cdb462080b))
* Extend support for PostgreSQL full-text search functions ([#558](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/558)) ([d68a334](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/d68a334a99805fffa994b295a98cbab4ea71761f))

## [4.2.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.1.0...v4.2.0) (2026-02-11)


### Features

* **#538:** Add support for accessing field from a composite type ([#542](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/542)) ([34bf515](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/34bf515d4a58afaf0c14992b50c8ca4946c7b4da))
* **#538:** Add support for the functions provided by `fuzzystrmatch` extension ([#540](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/540)) ([c8073c6](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c8073c6810f1b0796d28d47ae84b44c6838e716c))
* Add support for `ST_GeomFromGeoJSON` and `ST_AsGeoJSON` ([#545](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/545)) ([e7f4df1](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/e7f4df11b48f258595166b43e5621140460a037b))
* Support binding input arguments to several PostGIS functions ([#543](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/543)) ([161f74b](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/161f74bca557d8f5178a313b3b30208272bfeea1))

## [4.1.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v4.0.0...v4.1.0) (2026-02-03)


### Features

* **#522:** Support bounded infinity values in range types ([#523](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/523)) ([6e568d1](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/6e568d1bed8b29ec552bf603c01eeb735ef6ecdf))
* Add support for `AGE`, `DATE_PART`, `MAKE_DATE`, `MAKE_TIMESTAMP`, `MAKE_TIMESTAMPTZ`, `MAKE_TIME` ([#528](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/528)) ([5e6956a](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/5e6956ac5acdad1f7ed8870d5fecb5851c1bb868))
* Add support for `ARRAY_FILL`, `ARRAY_LOWER`, `ARRAY_SAMPLE`, `ARRAY_UPPER`, `JSONB_BUILD_ARRAY`, `JSON_BUILD_ARRAY` ([#530](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/530)) ([a2091e8](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/a2091e86c868bf1ac5ac477210db1eafa53bfe5d))
* Add support for `CONCAT_WS`, `FORMAT`, `LEFT`, `REPEAT`, `REVERSE`, `RIGHT` ([#533](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/533)) ([83678f5](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/83678f5276ea8a51eaaaaff7e31fed64ecaee870))
* Add support for `JSONB_EXTRACT_PATH`, `JSON_EXTRACT_PATH`, `JSONB_EXTRACT_PATH_TEXT`, `JSON_EXTRACT_PATH_TEXT`, `JSONB_TO_TSVECTOR`, `JSONB_TYPEOF` ([#535](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/535)) ([578e528](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/578e5287fe060dc8d78104556be411bbe1d24f04))

## [4.0.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.7.0...v4.0.0) (2025-12-30)


### ⚠ BREAKING CHANGES

* modernize with PHP 8.2 features (like read-only classes) ([#503](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/503))
* drop support for PHP 8.1 ([#468](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/468))
* remove deprecations scheduled for v4.0 ([#469](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/469))

### Features

* **#510:** Add support for `UUID[]` data type ([#511](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/511)) ([1c9cafb](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/1c9cafb0a57c8fc3f7e1cf441de1908d032c8562))
* Add support for hashing and cryptographic functions `MD5`, `SHA224`, `SHA256`, `SHA384`, `SHA512` ([#507](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/507)) ([3e42396](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/3e42396f2dabf7b93cd912d2ade802d635b40c53))
* Add support for PostGIS functions `ST_ConcaveHull`, `ST_CurveN`, `ST_Letters`, `ST_NumCurves`, `ST_RemoveIrrelevantPointsForView`, `ST_RemoveSmallParts`, `ST_SimplifyPolygonHull`, `ST_TriangulatePolygon` ([#505](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/505)) ([2992811](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/299281132db21bb7ed1f564a13515525598866a7))
* Add support for PostGIS functions `ST_HasZ`, `ST_HasM`, `ST_CoverageUnion`, `ST_LineExtend` ([#504](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/504)) ([826ffef](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/826ffef1a9b62fff1bb7eea250b085a4711da551))
* Add the missing support for `null` values in the network array data types ([#517](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/517)) ([7fb6dc7](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/7fb6dc764391a708fca205755e79f2c827c2806f))
* Drop support for PHP 8.1 ([#468](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/468)) ([94f2ed8](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/94f2ed83ee9f44d76c0937cbe9494f267ade3efe))
* Modernize with PHP 8.2 features (like read-only classes) ([#503](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/503)) ([20b29b1](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/20b29b101e3adf0bac6a9ac9f58e529f9e905068))
* Remove deprecations scheduled for v4.0 ([#469](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/469)) ([73585aa](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/73585aa299e528450c8159517f0819dba6806319))

## [3.7.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.6.2...v3.7.0) (2025-12-13)


### Features

* Add support for `DATE_TRUNC` ([#493](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/493)) ([01b564a](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/01b564a3e6bd8b7c4a55c8c11a56c851e670c7b0))
* Improve accidental misconfiguration through the use of constants for all DBAL types ([#486](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/486)) ([2fcdf95](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/2fcdf95dee307319655acbec7f43e4c59c7e19d8))

## [3.6.2](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.6.1...v3.6.2) (2025-11-25)


### Bug Fixes

* **#482:** Always preserve strings (even if they are obviously numerical) when transforming a `TEXTARRAY` value into a PHP array ([#488](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/488)) ([77eed3e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/77eed3eea3266b5f6b436f4bf624246299527d61))

## [3.6.1](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.6.0...v3.6.1) (2025-11-08)


### Bug Fixes

* **#473:** Add public getter methods to `Range` value objects ([#477](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/477)) ([9ba319e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/9ba319ea1d4cfeea48dfa6ab44d1820f51c689a9))
* **#474:** Support usage of arithmetic expressions in mathematical functions ([#475](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/475)) ([75b025d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/75b025d636b52621b4be47bd94ea1f163017450e))

## [3.6.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.5.1...v3.6.0) (2025-10-23)


### Features

* **#456:** Add convenience factory methods to `WktSpatialData` ([#459](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/459)) ([7242665](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/7242665ff5cee24a80dddf85efe3b4a463ba3cbb))
* **#458:** Ensure Doctrine returns PostgreSQL spatial data in text format (EWKT) instead of binary format (EWKB) ([#462](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/462)) ([8ac7a70](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/8ac7a703c078a5845beee35e2f7f767cd563fbb4))
* Add support for `uuid_extract_timestamp` and `uuid_extract_version` ([#466](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/466)) ([77a513f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/77a513fe4472bbcc7c001bd25648384c48b39b16))
* Add support for some new functions from PostgreSQL 18 ([#464](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/464)) ([118bfa3](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/118bfa361ccbb776fe7832a05da357f5557568c5))

## [3.5.1](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.5.0...v3.5.1) (2025-09-12)


### Bug Fixes

* **#446:** Restore `OVERLAPS` to its intended namespace and strengthen its test coverage ([#447](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/447)) ([6435f06](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/6435f0673250bd9e4f65b8918ff000c7b21b788a))

## [3.5.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.4.1...v3.5.0) (2025-09-06)


### Features

* **#305, #432:** Add support for PostGIS functions for topological and distance relationships ([#434](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/434)) ([2922b63](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/2922b63012b77a76002436985fd1808541801b43))
* **#305:** Add support for PostGIS measurement, overlay and geometry processing functions ([#435](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/435)) ([9724452](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/97244528f815f521d32e2c808f241245df67e139))
* **#305:** Add support for PostGIS operators ([#430](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/430)) ([5b5583b](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/5b5583b9db30b0ba55c6047539242359a432a56e))
* **#305:** Add support for PostGIS's types of `GEOGRAPHY`, `GEOMETRY` and their array variations ([#421](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/421)) ([d97caae](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/d97caae042ecbdd1e958b512e38ca4d56fd3d711))
* **#410:**  add support for `LTREE` type ([#411](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/411)) ([5a6563d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/5a6563d3431d7ea670407363527a645b3d25db32))
* **#440:** Add support for functions to use with the `LTREE` data type ([#440](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/440)) ([745b269](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/745b2695d334e8f352a6e24469ba2f39e175d1cb))
* Add support for `websearch_to_tsquery` ([#437](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/437)) ([be90545](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/be9054563fbdfda912256d4ff24d8d971eddc7ec))


### Bug Fixes

* **#424:** Address unintentional loss of string data type when retrieving PHP array item values from a stored `TextArray` value ([#443](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/443)) ([bdb8df2](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/bdb8df28f173d0e5b8510fa33c529af42fc01660))
* Address broken escaping of array items for `JsonbArray` and preserve integer values as strings if they are outside PHP integer range ([#442](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/442)) ([d213967](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/d2139679a6b193df3e45ce04c8e56ebbc9dcf6f2))


### Code Refactoring

* **#305:** Move PostGIS operators in a dedicated namespace ([#433](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/433)) ([522e653](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/522e653f4e1bff8de7b99c9171e5ae573e5dee1a))

## [3.4.1](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.4.0...v3.4.1) (2025-08-03)


### Bug Fixes

* **#399:** Support array types for `CAST` ([#406](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/406)) ([465963e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/465963ef0c398c1e22cf58d5db933e2d24ede569))

## [3.4.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.3.0...v3.4.0) (2025-08-01)


### Features

* **#401:** Improve JSON field extraction by adding index support ([#402](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/402)) ([8d18b35](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/8d18b35ddbc4c9a059b5e6b4e22f12490b28c3f6))

## [3.3.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.2.2...v3.3.0) (2025-07-29)


### Features

* Add support for formatting functions `to_char`, `to_date`, `to_number`, `to_timestamp` ([#386](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/386)) ([7a047e8](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/7a047e840bd4b1df608eb56ee796d19e209077e8))
* Add support for range types ([#396](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/396)) ([cc4749c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/cc4749c6f6df4b058c33caca3d21945d5e9a7f01))

## [3.2.2](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.2.1...v3.2.2) (2025-06-15)


### Bug Fixes

* **#351:** Correct round-trip handling of special characters between PHP and PostgreSQL ([#391](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/391)) ([979a581](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/979a5815faed6c2139c530abc6fbd60ff26c7f1b))

## [3.2.1](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.2.0...v3.2.1) (2025-05-24)


### Bug Fixes

* **#351:** Remove invalid or non-PostgreSQL-compliant test cases; ensure edge cases for backslashes, quotes, special characters, and NULL handling are covered ([#385](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/385)) ([c5f7327](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c5f73279bc32bb185a93d81363a014193b6c1657))
* **#367:** Change to uppercase the return value of `getSQLDeclaration` ([#368](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/368)) ([7e4be89](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/7e4be89bfd630356f390bdd3e457500b78c568ad))

## [3.2.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.1.0...v3.2.0) (2025-05-23)


### Features

* Add support for arithmetic functions `ABS`, `CEIL`, `FLOOR`, `ROUND` and `TRUNC` ([#369](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/369)) ([3f04c0e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/3f04c0ea41f85d218e2b62d3de5bc999b2bc4ed5))
* Add support for mathematical functions `CBRT`, `DEGREES`, `EXP`, `LN`, `LOG`, `PI`, `POWER`, `RADIANS`, `RANDOM`, `SIGN` and `WIDTH_BUCKET` ([#383](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/383)) ([3665a25](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/3665a25bffc86c4596927f386022fd45b8d9d9db))
* Add support for specifying explicit range bounds ([#380](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/380)) ([d83a099](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/d83a099e8b39c8e354e250322e6f7b2328b1f680))

## [3.1.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.0.2...v3.1.0) (2025-05-03)


### Features

* Add support for `ARRAY_POSITION()` and `ARRAY_POSITIONS()` ([#366](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/366)) ([a1dc059](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/a1dc059965175d23a8efbf99afd2ab99a2d79564))
* Add support for `DATE_ADD()`, `DATE_SUBTRACT()` and `DATE_BIN()` ([#345](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/345)) ([c3cb08d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/c3cb08d6af36057a0ce88fd184f91c243bcab5da))
* Add support for `JSONB_PATH_EXISTS()`, `JSONB_PATH_MATCH()`, `JSONB_PATH_QUERY()`, `JSONB_PATH_QUERY_ARRAY()` and `JSONB_PATH_QUERY_FIRST()` ([#346](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/346)) ([0cda902](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/0cda90218c4330b78c2a94f757e30e4045c70768))
* Add support for `POINT` and `POINT[]` data types ([#348](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/348)) ([18ec906](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/18ec906be3f87473b842aaa4038cc097d46e6495))
* Add support for `REGEXP_COUNT()`, `REGEXP_INSTR()` and `REGEXP_SUBSTR()` and extend support for `REGEXP_REPLACE()` ([#352](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/352)) ([9959476](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/995947610b8538e35b5a5a5233a04b22dd202bd5))
* Add support for distance operator `<@>` ([#361](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/361)) ([8dbbf8c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/8dbbf8c71b801bd624829e04504919d730ff4a57))
* Extend existing function support with optional boolean parameters ([#347](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/347)) ([67265cc](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/67265cc84313b6cb447f6ec3a67f3b99dba4bde2))
* Extend support of `REGEXP_LIKE()`, `REGEXP_MATCH()` and `REGEXP_REPLACE()` while deprecating the legacy limited flagged variations of `FlaggedRegexpLike`, `FlaggedRegexpMatch` and `FlaggedRegexpReplace` ([#357](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/357)) ([ef688dc](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/ef688dc2d62c702fbcb85c8474e15f687de82ea5))


### Code Refactoring

* Allow multiple node mapping patterns to be used and their arguments to be validated in variadic functions ([#350](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/350)) ([e111dd2](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/e111dd28da6985324d0b9b181daf73dcbc97bb00))
* Allow node mapping in variadic functions to have different patterns, thus opening the path to a combination of node types (compared to the previous single type support) ([#349](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/349)) ([6a5ba9e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/6a5ba9ef21b24b0e6107d85e67725a4c96f3ab8a))
* Stricter method argument types when handling variadic functions ([#343](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/343)) ([553a30c](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/553a30c2e26c4b8e69b14ad4d791dd7f7d0670d8))

## [3.0.2](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.0.1...v3.0.2) (2025-04-11)


### Bug Fixes

* Avoid infinite parsing loop for `GREATEST()` and `LEAST()` by using `SimpleArithmeticExpression` ([#338](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/338)) ([169192b](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/169192bb6aafc1a8851e6ab38737c27c87706bf8))

## [3.0.1](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v3.0.0...v3.0.1) (2025-04-06)


### Bug Fixes

* Restore support for unquoted string values stored in `text[]` ([#333](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/333)) ([339e988](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/339e988dd6669d6930a39deb4ad7be74ffecc78d))

## [3.0.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v2.10.3...v3.0.0) (2025-03-30)


### ⚠️🚨 BREAKING CHANGES

_For detailed upgrade guide read here: [UPGRADE.md](docs/UPGRADE.md)_

#### 1. Type Preservation for PostgreSQL numerical and text arrays

The library now attempts to strictly preserve the type of values when converting between PostgreSQL arrays and PHP arrays. This affects all array type handlers including `TextArray`, integer arrays, and boolean arrays.

**What changed:** Previously, numeric values could lose their type information during conversion (e.g., floats might become integers, string representations of numbers might become actual numbers). With version 3.0.0, the original data types are preserved in both directions. The change comes from PR [#304](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/304).

**Examples:**
- Integer values like `1` remain integers
- Float values like `1.5` remain floats
- String representations like `'1'` remain strings
- Boolean values like `true`/`false` remain booleans
- Scientific notation like `'1.23e5'` is preserved

#### 2. Refactored Exception Handling for JsonbArray

The exception handling for `JsonbArray` has been refactored to be more consistent with the network types approach, providing clearer error messages and better diagnostics.

**What changed:** Previously, generic exceptions were thrown when JSON array conversion failed. With version 3.0.0, specific `InvalidJsonbArrayItemForPHPException` is used with more descriptive error messages about the exact nature of the failure. The change comes from PR [#311](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/311).

### Features

#### Added new data types
* Add support for array of float types `real[]` and `double precision[]` ([#307](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/307)) ([1db35ac](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/1db35ac6f73b12e2691ca35fc6c63b0b8a3c4b28))
* Add support for network types `inet`, `inet[]`, `cidr`, `cidr[]`, `macaddr`, `macaddr[]` ([#310](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/310)) ([ba3f9f2](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/ba3f9f2833fc68f4e36ae7202396794fc43ecb63))

#### Added new functions
* Add support for `any_value()` ([#323](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/323)) ([19ee3db](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/19ee3dbd4497195bbcd3b4df7608232de0f32b8a))
* Add support for `array_shuffle()` ([#324](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/324)) ([90a9b9e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/90a9b9e84f8ec9a0dc9fd81b2d80ae48b59f2e57))
* Add support for `xmlagg()` ([#318](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/318)) ([0b4db8a](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/0b4db8a930964b9292e7d6f79678dbc76b9d841a))

#### Extended support in some existing functions
* Add support for `NULL` value in `array_append()`, `array_replace()`, `array_prepend()`, `array_remove()` ([#322](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/322)) ([396856f](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/396856f81c40b2eefed801995c1fced455e8a8dd))
* Add support for `DISTINCT` and `ORDER BY` clauses to `json_agg()` and `jsonb_agg()` ([#317](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/317)) ([4cdc638](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/4cdc638841b23449daa9d9c0a5f9e53e15724fa3))
* Add support for `DISTINCT` clause to `array_agg()` ([#316](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/316)) ([3c46021](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/3c4602109754b345277e292e86ffd03200d91fa8))

### Code Refactoring
* Modernise the validation in active code and the associated tests when dealing with integer arrays ([#308](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/308)) ([67c344e](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/67c344e11e16529049422b9fe9024310594a0392))

## [2.10.3](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v2.10.2...v2.10.3) (2025-03-24)


### Bug Fixes

* Add support for Lexer v1 (allowed by ORM &lt; v2.15) ([#300](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/300)) ([16fd227](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/16fd227d1841eccfff2ffe62a4d4c0b81c9fc3e3))

## [2.10.2](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v2.10.1...v2.10.2) (2025-03-20)


### Bug Fixes

* Improve BC by deprecating `customiseFunction` instead of renaming it straight away ([#294](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/294)) ([910d328](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/910d3289fe9cb0e605765cf301ae4e86c5845e63))

## [2.10.1](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v2.10.0...v2.10.1) (2025-03-14)


### Bug Fixes

* Wrap up ORM v3 throwable when parsing fails in variadic functions ([#285](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/285)) ([59a8cb9](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/59a8cb9ed84a45a8ea7da2f19e05e921400c934b))

## [2.10.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v2.9.0...v2.10.0) (2025-03-13)


### Features

* Add (limited) support for `json_exists`, `json_query`, `json_scalar`, `json_serialize` and `json_value` ([#277](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/277)) ([4a26400](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/4a264003aa6ce58c65335b708dc1036d02217f08))
* Add multiple arguments support for `ARRAY` ([#279](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/279)) ([7f2b05d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/7f2b05d21a665d44d5fac07ac0f03f1ff99647bf))


### Code Refactoring

* Introduce `BaseRegexpFunction` and `ParserException` ([#269](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/269)) ([fed0367](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/fed0367baa8cedffe309bd25e1885fb23f6449c8))
* Validate that variadic functions have only the expected count of arguments ([#274](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/274)) ([019f84d](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/019f84d23df6e85c7f5658b94c5992699e8082e3))

## [2.9.0](https://github.com/martin-georgiev/postgresql-for-doctrine/compare/v2.8.0...v2.9.0) (2025-03-12)


### Features

* Add limited support for `json_build_object` and `jsonb_build_object` ([#268](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/268)) ([2605f5a](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/2605f5accfedb23b5aa31afe5349ada77cd50258))
* Add support for `ORDER BY` clause for `array_agg()` ([#267](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/267)) ([7c64742](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/7c64742d5e3f52bb350fa630efda1ef9ac98d352))
* Add support for range functions ([#263](https://github.com/martin-georgiev/postgresql-for-doctrine/issues/263)) ([2fa8434](https://github.com/martin-georgiev/postgresql-for-doctrine/commit/2fa8434f517f3bf3ecb4873956bd134b4df8112b))
