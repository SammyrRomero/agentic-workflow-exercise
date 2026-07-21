# Data Migration Script Contract

## Command

```bash
php artisan migrate:from-mysql
```

## Options

| Option | Required | Description |
|--------|----------|-------------|
| `--mysql-host` | Yes | MySQL server hostname |
| `--mysql-port` | No | MySQL server port (default: 3306) |
| `--mysql-database` | Yes | MySQL database name |
| `--mysql-user` | Yes | MySQL username |
| `--mysql-password` | Yes | MySQL password |
| `--sqlite-path` | No | Target SQLite file path (default: database/database.sqlite) |
| `--force` | No | Proceed without confirmation prompt |

## Migration Process

1. Connect to MySQL via PDO
2. Verify SQLite target file does not exist (or confirm overwrite with `--force`)
3. Read all tables from MySQL `information_schema`
4. Generate SQLite-compatible `CREATE TABLE` statements (convert ENUM→VARCHAR, remove engine/charset/collation clauses)
5. Create tables in SQLite
6. Batch-export rows from MySQL and import into SQLite (batches of 500 rows)
7. Verify record counts match between source and target
8. Report summary of migrated tables and row counts

## Output

```
Migration Summary:
  Tables migrated: 12
  Total records: 1,547
  Errors: 0
  Duration: 3.2 seconds
  SQLite file size: 2.1 MB
```

## Error Handling

- If connection to MySQL fails, abort immediately with error message
- If a table creation fails, log and continue (report at end)
- If a row insert fails, log the error and continue with next batch
- Final report includes per-table success/failure counts
