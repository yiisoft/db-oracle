# Oracle driver for Yii Database Change Log

## 2.1.1 under development

- no changes in this release.

## 2.1.0 December 26, 2026

- New #411: Add Oracle implementation of `UuidValue` expression (@KalimeroMK)
- Chg #417: Replace Psalm with PHPStan (@vjik)
- Enh #392: Explicitly import classes and functions in "use" section (@mspirkov)
- Enh #393: Remove unnecessary files from Composer package (@mspirkov)
- Enh #394: Add `ext-pdo_oci` to `require` section of `composer.json` (@Tigrov)
- Enh #419: Add PHP 8.6 support (@vjik)

## 2.0.0 December 05, 2025

- New #236, #349: Implement `ColumnInterface` classes according to the data type of database table columns
  for type casting performance. Related with yiisoft/db#752 (@Tigrov)
- New #276, #288: Implement `ColumnFactory` class (@Tigrov)
- New #280, #291: Realize `ColumnBuilder` class (@Tigrov)
- New #282, #291, #299, #302: Add `ColumnDefinitionBuilder` class (@Tigrov)
- New #292: Override `QueryBuilder::prepareBinary()` method (@Tigrov)
- New #301: Add `IndexType` class (@Tigrov)
- New #303: Support JSON type (@Tigrov)
- New #307: Add parameters `$ifExists` and `$cascade` to `CommandInterface::dropTable()` and
  `DDLQueryBuilderInterface::dropTable()` methods (@vjik)
- New #311: Add `caseSensitive` option to like condition (@vjik)
- New #316: Realize `Schema::loadResultColumn()` method (@Tigrov)
- New #323: Use `DateTimeColumn` class for datetime column types (@Tigrov)
- New #357, #363: Implement `ArrayMergeBuilder`, `LongestBuilder` and `ShortestBuilder` classes (@Tigrov)
- New #358: Add `Connection::getColumnBuilderClass()` method (@Tigrov)
- New #382: Add enumeration column type support (@vjik)
- New #387: Add source of column information (@Tigrov)
- Chg #272: Replace call of `SchemaInterface::getRawTableName()` to `QuoterInterface::getRawTableName()` (@Tigrov)
- Chg #294: Update `QueryBuilder` constructor (@Tigrov)
- Chg #306, #385: Change supported PHP versions to `8.1 - 8.5` (@Tigrov, @vjik)
- Chg #310: Remove usage of `hasLimit()` and `hasOffset()` methods of `DQLQueryBuilder` class (@Tigrov)
- Chg #326: Add alias in `DQLQueryBuilder::selectExists()` method for consistency with other DBMS (@Tigrov)
- Chg #330: Rename `insertWithReturningPks()` to `insertReturningPks()` in `Command` and `DMLQueryBuilder` classes (@Tigrov)
- Chg #332: Use `\InvalidArgumentException` instead of `Yiisoft\Db\Exception\InvalidArgumentException` (@DikoIbragimov)
- Chg #365: Update expression namespaces according to changes in `yiisoft/db` package (@Tigrov)
- Chg #378: Throw exception on "unsigned" column usage (@vjik)
- Enh #255, #321: Implement and use `SqlParser` class (@Tigrov)
- Enh #260: Support `Traversable` values for `DMLQueryBuilder::batchInsert()` method with empty columns (@Tigrov)
- Enh #268: Rename `batchInsert()` to `insertBatch()` in `DMLQueryBuilder` and change parameters 
  from `$table, $columns, $rows` to `$table, $rows, $columns = []` (@Tigrov)
- Enh #275: Refactor PHP type of `ColumnSchemaInterface` instances (@Tigrov)
- Enh #277: Raise minimum PHP version to `^8.1` with minor refactoring (@Tigrov)
- Enh #279: Separate column type constants (@Tigrov)
- Enh #281: Update according changes in `ColumnSchemaInterface` (@Tigrov)
- Enh #283, #344: Refactor `Dsn` class (@Tigrov)
- Enh #286: Use constructor to create columns and initialize properties (@Tigrov)
- Enh #288, #317: Refactor `Schema::findColumns()` method (@Tigrov)
- Enh #289: Refactor `Schema::normalizeDefaultValue()` method and move it to `ColumnFactory` class (@Tigrov)
- Enh #293: Use `ColumnDefinitionBuilder` to generate table column SQL representation (@Tigrov)
- Enh #296: Remove `ColumnInterface` (@Tigrov)
- Enh #298: Rename `ColumnSchemaInterface` to `ColumnInterface` (@Tigrov)
- Enh #298: Refactor `DMLQueryBuilder::prepareInsertValues()` method (@Tigrov)
- Enh #299: Add `ColumnDefinitionParser` class (@Tigrov)
- Enh #299: Convert database types to lower case (@Tigrov)
- Enh #300: Replace `DbArrayHelper::getColumn()` with `array_column()` (@Tigrov)
- Enh #306: Minor refactoring (@Tigrov)
- Enh #313, #347: Refactor according changes in `db` package (@Tigrov)
- Enh #315: Remove `getCacheKey()` and `getCacheTag()` methods from `Schema` class (@Tigrov)
- Enh #318, #320: Use `DbArrayHelper::arrange()` instead of `DbArrayHelper::index()` method (@Tigrov)
- Enh #319: Support `boolean` type (@Tigrov)
- Enh #324: Refactor `Command::insertWithReturningPks()` method (@Tigrov)
- Enh #325: Refactor `DMLQueryBuilder::upsert()` method (@Tigrov)
- Enh #327, #343: Refactor constraints (@Tigrov)
- Enh #336: Provide `yiisoft/db-implementation` virtual package (@vjik)
- Enh #340: Adapt to `Param` refactoring in `yiisoft/db` package (@vjik)
- Enh #341, #342, #345: Adapt to conditions refactoring in `yiisoft/db` package (@vjik)
- Enh #348: Remove `TableSchema` class and refactor `Schema` class (@Tigrov)
- Enh #350: Adapt to `Like` changes in `yiisoft/db` package (@vjik)
- Enh #352: Support column's collation (@Tigrov)
- Enh #359: Update `DMLQueryBuilder::update()` method to adapt changes in `yiisoft/db` (@rustamwin)
- Enh #360: Refactor `DMLQueryBuilder::upsert()` method (@Tigrov)
- Enh #373: Adapt to `DQLQueryBuilderInterface::buildWithQueries()` signature changes in `yiisoft/db` package (@vjik)
- Bug #285: Fix `DMLQueryBuilder::insertBatch()` method (@Tigrov)
- Bug #305: Explicitly mark nullable parameters (@vjik)
- Bug #383: Fix column definition parsing in cases with parentheses (@vjik)

## 1.3.0 March 21, 2024

- Enh #248: Change property `Schema::$typeMap` to constant `Schema::TYPE_MAP` (@Tigrov)
- Enh #251: Allow to use `DMLQueryBuilderInterface::batchInsert()` method with empty columns (@Tigrov)
- Enh #253: Resolve deprecated methods (@Tigrov)
- Bug #238: Fix execution `Query` without table(s) to select from (@Tigrov)
- Bug #250: Fix `Command::insertWithReturningPks()` method for table without primary keys (@Tigrov)
- Bug #254: Fix, table sequence name should be null if sequence name not found (@Tigrov)

## 1.2.0 November 12, 2023

- Enh #230: Improve column type #230 (@Tigrov)
- Enh #243: Move methods from `Command` to `AbstractPdoCommand` class (@Tigrov)
- Bug #233: Refactor `DMLQueryBuilder`, related with yiisoft/db#746 (@Tigrov)
- Bug #240: Remove `RECURSIVE` expression from CTE queries (@Tigrov)
- Bug #242: Fix `AbstractDMLQueryBuilder::batchInsert()` for values as associative arrays, 
  related with yiisoft/db#769 (@Tigrov)

## 1.1.0 July 24, 2023

- Enh #225: Typecast refactoring (@Tigrov)
- Enh #226: Add support for auto increment in primary key column. (@terabytesoftw)
- Bug #229: Fix bugs related with default value (@Tigrov)

## 1.0.0 April 12, 2023

- Initial release.
