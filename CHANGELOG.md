# Changelog

All notable changes to `elasticsearch-query-builder` will be documented in this file.

## 3.13.0 - 2026-12-16

### What's Changed

* Add `FunctionScoreQuery` for adjusting result ranking with score functions by @chirag-techrayslabs in https://github.com/spatie/elasticsearch-query-builder/pull/89
* Test zero-valued function score options and clearing options with `null`, document a missing-value fallback, and clarify which query the wrapper scores in https://github.com/spatie/elasticsearch-query-builder/pull/91

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.12.0...3.13.0

## 3.12.0 - 2026-12-15

### What's Changed

* Add `StatsAggregation` and `ValueCountAggregation` by @chirag-techrayslabs in https://github.com/spatie/elasticsearch-query-builder/pull/86
* Add optional date format, time zone, boost and relation settings to `RangeQuery` by @chirag-techrayslabs in https://github.com/spatie/elasticsearch-query-builder/pull/88
* Test clearing range options with `null` and preserving a zero boost in https://github.com/spatie/elasticsearch-query-builder/pull/90
* Clarify the range query options in the documentation.

Existing range query output is unchanged when the new options are not set.

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.11.0...3.12.0

## 3.11.0 - 2026-07-30

### What's Changed

* Fix `ReverseNestedAggregation` emitting an empty `aggs` array by @ramicbenjamin in https://github.com/spatie/elasticsearch-query-builder/pull/83
* Add RangeAggregation by @ramicbenjamin in https://github.com/spatie/elasticsearch-query-builder/pull/84

### New Contributors

* @ramicbenjamin made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/83

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.10.0...3.11.0

## 3.10.0 - 2026-04-28

### What's Changed

* Add source() and retrieveFields(), deprecate fields() by @freekmurze in https://github.com/spatie/elasticsearch-query-builder/pull/82

### New Contributors

* @freekmurze made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/82

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.9.2...3.10.0

## 3.9.2 - 2026-01-05

### What's Changed

* feat: Enhance Builder class by adding Conditionable trait for improved query capabilities by @greezen in https://github.com/spatie/elasticsearch-query-builder/pull/79

### New Contributors

* @greezen made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/79

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.9.1...3.9.2

## 3.9.1 - 2025-12-01

### What's Changed

* Terms aggregation: Support "include" and "exclude" options for filtering values by @sventendo in https://github.com/spatie/elasticsearch-query-builder/pull/78

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.9.0...3.9.1

## 3.9.0 - 2025-09-29

### What's Changed

* Update issue template by @AlexVanderbist in https://github.com/spatie/elasticsearch-query-builder/pull/77
* Added `ScriptSort` on Query Builder by @chirag-techrayslabs in https://github.com/spatie/elasticsearch-query-builder/pull/75
* Comprehensive ElasticSearch Query and Aggregation Enhancement by @summerKK in https://github.com/spatie/elasticsearch-query-builder/pull/76

### New Contributors

* @AlexVanderbist made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/77

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.8.1...3.9.0

## 3.8.1 - 2025-08-04

### What's Changed

* Add isEmpty method to BoolQuery by @floristenhove in https://github.com/spatie/elasticsearch-query-builder/pull/72
* Fix missing parameter type restrictions in aggregations and sorts by @summerKK in https://github.com/spatie/elasticsearch-query-builder/pull/74

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.8.0...3.8.1

## 3.8.0 - 2025-06-05

### What's Changed

* Add operator, boost, prefix length, and max expansions to MultiMatchQuery by @floristenhove in https://github.com/spatie/elasticsearch-query-builder/pull/71

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.7.0...3.8.0

## 3.7.0 - 2025-04-14

### What's Changed

* Add DateHistogramAggregation by @Crmteam-IVG in https://github.com/spatie/elasticsearch-query-builder/pull/66

### New Contributors

* @Crmteam-IVG made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/66

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.6.0...3.7.0

## 3.6.0 - 2025-03-10

### What's Changed

* Add the min_score to the builder by @wgriffioen in https://github.com/spatie/elasticsearch-query-builder/pull/68

### New Contributors

* @wgriffioen made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/68

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.5.1...3.6.0

## 3.5.1 - 2025-02-19

### What's Changed

* Collapse: Make use of nested inner hits query object by @sventendo in https://github.com/spatie/elasticsearch-query-builder/pull/67

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.5.0...3.5.1

## 3.5.0 - 2025-02-11

### What's Changed

* Add elasticsearch `collapse` on query builder by @chirag-techrayslabs in https://github.com/spatie/elasticsearch-query-builder/pull/65

### New Contributors

* @chirag-techrayslabs made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/65

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.4.0...3.5.0

## 3.4.0 - 2025-02-10

### What's Changed

* Add MultiBuilder to support multi-search API  by @chrispappas in https://github.com/spatie/elasticsearch-query-builder/pull/64

### New Contributors

* @chrispappas made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/64

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.3.0...3.4.0

## 3.3.0 - 2025-01-20

### What's Changed

* Add boost parameter to Terms query by @floristenhove in https://github.com/spatie/elasticsearch-query-builder/pull/54
* Nested query improvements by @dam-bal in https://github.com/spatie/elasticsearch-query-builder/pull/53

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.2.2...3.3.0

## 3.2.2 - 2025-01-17

### What's Changed

* Fix missing args for create func by @l3aro in https://github.com/spatie/elasticsearch-query-builder/pull/60

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.2.1...3.2.2

## 3.2.1 - 2025-01-17

### What's Changed

* Support operator in MatchQuery by @l3aro in https://github.com/spatie/elasticsearch-query-builder/pull/59

### New Contributors

* @l3aro made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/59

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.2.0...3.2.1

## 3.2.0 - 2024-11-21

### What's Changed

* Add percolate query by @floristenhove in https://github.com/spatie/elasticsearch-query-builder/pull/57
* Allow setting values to null for RangeQuery by @bram-pkg in https://github.com/spatie/elasticsearch-query-builder/pull/56
* Add geoshape query by @floristenhove in https://github.com/spatie/elasticsearch-query-builder/pull/58

### New Contributors

* @floristenhove made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/57
* @bram-pkg made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/56

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.1.0...3.2.0

## 3.1.0 - 2024-10-03

### What's Changed

* feat: add MatchPhraseQuery by @summerKK in https://github.com/spatie/elasticsearch-query-builder/pull/50

### New Contributors

* @summerKK made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/50

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/3.0.0...3.1.0

## 3.0.0 - 2024-05-06

See [upgrading.md](./UPGRADING.md) for possible breaking changes.

### What's Changed

* Added Nested Sort by @dam-bal in https://github.com/spatie/elasticsearch-query-builder/pull/46

### New Contributors

* @dam-bal made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/46

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/2.7.0...3.0.0

## 2.7.0 - 2024-05-06

### What's Changed

* Allow `bool` and `int` as types for term query by @sventendo in https://github.com/spatie/elasticsearch-query-builder/pull/34
* Fix: Include `size` and `from` in getPayload by @harlequin410 in https://github.com/spatie/elasticsearch-query-builder/pull/35
* Allow filter aggregation without using nested aggregations by @sventendo in https://github.com/spatie/elasticsearch-query-builder/pull/37

### New Contributors

* @sventendo made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/34
* @harlequin410 made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/35

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/2.6.0...2.7.0

## 2.6.0 - 2024-04-25

### What's Changed

* Add minimum_should_match support for BoolQuery by @srowan in https://github.com/spatie/elasticsearch-query-builder/pull/38

### New Contributors

* @srowan made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/38

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/2.5.0...2.6.0

## 2.5.0 - 2024-04-25

### What's Changed

* Add boost parameter to MatchQuery by @MilanLamote in https://github.com/spatie/elasticsearch-query-builder/pull/42

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/2.4.0...2.5.0

## 2.4.0 - 2024-04-19

### What's Changed

* Add post filter logic and enhance readme by @MilanLamote in https://github.com/spatie/elasticsearch-query-builder/pull/41

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/2.3.0...2.4.0

## 2.3.0 - 2024-04-17

### What's Changed

* Add highlighting by @MilanLamote in https://github.com/spatie/elasticsearch-query-builder/pull/39

### New Contributors

* @MilanLamote made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/39

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/2.2.0...2.3.0

## 2.2.0 - 2024-03-26

### What's Changed

* Added able track total hits by @nick-rashkevich in https://github.com/spatie/elasticsearch-query-builder/pull/36

### New Contributors

* @nick-rashkevich made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/36

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/2.1.0...2.2.0

## 2.1.0 - 2023-02-17

### What's Changed

- IB-1280 added sum aggregation by @webbaard in https://github.com/spatie/elasticsearch-query-builder/pull/26

### New Contributors

- @webbaard made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/26

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/2.0.1...2.1.0

## 2.0.1 - 2022-10-10

### What's Changed

- Fix `Builder::search()` return data type by @imdhemy in https://github.com/spatie/elasticsearch-query-builder/pull/24

### New Contributors

- @imdhemy made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/24

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/2.0.0...2.0.1

## 2.0.0 - 2022-07-22

### What's Changed

- Elasticseach ^8.0 support by @h-rafiee in https://github.com/spatie/elasticsearch-query-builder/pull/19

### New Contributors

- @h-rafiee made their first contribution in https://github.com/spatie/elasticsearch-query-builder/pull/19

**Full Changelog**: https://github.com/spatie/elasticsearch-query-builder/compare/1.4.0...2.0.0

## 1.4.0 - 2022-07-20

- add `TermsQuery`

## 1.3.0 - 2021-08-06

- add `PrefixQuery`

## 1.2.2 - 2021-07-29

- remove debug statements (again :facepalm:)

## 1.2.1 - 2021-07-29

- remove debug statements

## 1.2.0 - 2021-07-28

- add `type` to `MultiMatchQuery`

## 1.1.2 - 2021-07-22

- fix `search_after` parameter in request body

## 1.1.1 - 2021-07-22

- add `search_after` to request body

## 1.1.0 - 2021-07-22

- provide default sort order
- add `searchAfter` method

## 1.0.0 - 2021-07-07

- initial release
