# Import Salesforce File Notes

## Overview

A repeatable Artisan command that imports `File_Note__c` records from Salesforce NodifiCRM into the Nodifi `notes` table. The command accepts a `groupId` argument and operates on records scoped to that broker group. It is designed to run per group — after the contact/individual reconciliation process has populated `external_id` and `mycrm_id` on `individuals` and `organisations` — but can be re-run safely at any time.

The command defaults to `--dry-run` mode, which performs all matching and resolution logic and prints a full summary without writing anything to the database. Pass `--commit` to commit the import.

The command is idempotent: a new `external_id` column on the `notes` table stores the Salesforce `File_Note__c.Id`, so already-imported records are silently skipped on subsequent runs. This also means the command can be interrupted and safely restarted without duplicating data.

---

## Data Volume (208,068 total File_Note__c records)

| Relationship Field                     | Count   | Match Strategy                                               | Estimated Coverage |
| -------------------------------------- | ------- | ------------------------------------------------------------ | ------------------ |
| Related_Opportunity__c → Application   | 115,569 | NodifiApplicationExternalID__c is applications.id (direct)   | ~99.8%             |
| Related_Lead__c → Lead                 | 58,915  | Lead.NodifiLead__c = leads.id                                | ~96.6%             |
| Related_Account__c → Individual        | 13,764  | See below                                                    | Partial            |
| Related_Account__c → Organisation      | 24,834  | See below                                                    | Partial            |
| Related_Contact__c → Individual        | 1,439   | See below                                                    | ~93.9%             |
| Related_Case__c                        | 1       | Skipped                                                      | N/A                |

### Account/Contact Matching Strategy

Account and Contact-linked notes use a two-phase fallback lookup to maximise matches:

**Phase 1 — external_id (NodifiID__c)**

- Match SF `Account.NodifiID__c` against `organisations.id` and `Contact.NodifiID__c` against `individuals.id`
- Very low current coverage (~162 Accounts, ~61 Contacts) but will grow as reconciliation runs on a group-by-group basis

**Phase 2 — mycrm_id (MyCRM_ID__c / MyCRMID__c)**

- Match SF `Account.MyCRM_ID__c` against `organisations.mycrm_id` and `Contact.MyCRMID__c` or `individuals.mycrm_id`
- Note: field names differ between SF objects — `MyCRM_ID__c` on Account, `MyCRMID__c` on Contact
- Coverage: ~10,189 Account notes, ~1,351 Contact notes

Notes with no resolvable Nodifi entity (neither phase matches) are logged and skipped. The SF File_Note__c.Id of each skipped record is written to the command output at the end.

---

## Files to Create / Modify

### 1. Migration — `add_external_id_to_notes_table`

**File**: `database/migrations/YYYY_MM_DD_HHMMSS_add_external_id_to_notes_table.php`

Adds a single nullable, unique column to the `notes` table:

```php
$table->string('external_id')->nullable()->unique()->after('updated_by_id');
```

The column is named `external_id` (not `salesforce_id`) to remain generic, consistent with the same-named columns on `individuals`, `organisations`, and `leads`, and to accommodate potential future imports from other CRMs.

---

### 2. Artisan Command — `ImportSalesforceFileNotes`

**File**: `app/Console/Commands/ImportSalesforceFileNotes.php`

**Signature**: `app:import-salesforce-file-notes {groupId} {--commit : Execute changes (default is dry-run)}`

__class\*\*: `final class ImportSalesforceFileNotes extends Command`

The `--commit` flag opts into actually writing records, consistent with `crm:reconcile-application-contacts`. Without it, the command runs entirely in dry-run mode: all SF queries, matching, and resolution logic execute normally, but no `Note` records are created. The summary table shows what would be imported.

---

## Command Flow

```
1.  Inject the SalesforceApi instance
2.  Warn clearly if running in dry-run mode (default)
3.  Find the fallback user for the group (first user with role `4-1` / group-app-manager)
4.  Initialise an empty SF UserId → Nodifi User map (populated lazily per chunk)
5.  Run each import phase in order:
    a. Applications  (via Related_Opportunity__c)
    b. Leads         (via Related_Lead__c)
    c. Individuals   (via Related_Account__c, RecordType = Individual)
    d. Organisations (via Related_Account__c, RecordType = Organisation)
    e. Individuals   (via Related_Contact__c)
6.  Print a summary: imported / skipped (already exists) / unmatched per entity type
7.  In dry-run mode, remind the user to re-run with --no-dry-run to commit
```

---

## Import Phases

### Phase A — Application Notes

**Source**: File_Note__c.Related_Opportunity__c
**Match**: Opportunity.NodifiApplicationExternalID__c = applications.id
**Nodifi type**: `noteable_type = 'applications'`

1. Fetch all Application IDs for the group: `Application::where('group_id', $groupId)->pluck('id')`
2. Chunk into batches of 400
3. Per chunk, build an IN-clause SOQL query:
    ```sql
    SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
           LastModifiedById,
           Related_Opportunity__r.NodifiApplicationExternalID__c
    FROM File_Note__c
    WHERE Related_Opportunity__r.NodifiApplicationExternalID__c IN ('id1', 'id2', ...)
    ```
4. Handle pagination (see [Salesforce Pagination](#salesforce-pagination))
5. For each record, use NodifiApplicationExternalID__c directly as `noteable_id` — it is the `applications.id` value
6. Skip if `notes.external_id` already exists (idempotency check)
7. In dry-run mode, tally the record but do not write it
8. Otherwise, create `Note` records (see [Field Mapping](#field-mapping))

---

### Phase B — Lead Notes

**Source**: File_Note__c.Related_Lead__c
**Match**: Lead.NodifiLead__c = leads.id
**Nodifi type**: `noteable_type = 'leads'`

1. Fetch Lead IDs for the group:
    ```php
    Lead::whereHas('application', fn ($q) => $q->where('group_id', $groupId))->pluck('id')
    ```
2. Chunk into batches of 400
3. Per chunk SOQL:
    ```sql
    SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
           LastModifiedById, Related_Lead__r.NodifiLead__c
    FROM File_Note__c
    WHERE Related_Lead__r.NodifiLead__c IN ('id1', 'id2', ...)
    ```
4. Match NodifiLead__c → Lead ID
5. In dry-run mode, tally only; otherwise create Notes

---

### Phase C — Individual Notes (via Account)

**Source**: File_Note__c.Related_Account__c where Account.RecordType.Name = 'Individual'
**Match**:

- Primary: Account.NodifiID__c = individuals.external_id
- Fallback: Account.MyCRM_ID__c = individuals.mycrm_id

**Nodifi type**: `noteable_type = 'individuals'`

**Sub-phase C1 — external_id lookup:**

1. Fetch Individuals with `external_id` set: `Individual::where('owning_broker_group_id', $groupId)->whereNotNull('external_id')->pluck('id', 'external_id')`
   Result: `['sf_account_id' => nodifi_individual_id, ...]`
2. Chunk `external_id` values into batches of 400
3. SOQL:
    ```sql
    SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
           LastModifiedById, Related_Account__c
    FROM File_Note__c
    WHERE Related_Account__c IN ('sf_acct_id1', ...)
    ```
4. Map Related_Account__c → Individual ID via the lookup map
5. In dry-run mode, tally only; otherwise create Notes

**Sub-phase C2 — mycrm_id fallback:**

1. Fetch Individuals with `mycrm_id` set but `external_id` null — excluding those already covered by C1:
   `Individual::where('owning_broker_group_id', $groupId)->whereNotNull('mycrm_id')->whereNull('external_id')->pluck('id', 'mycrm_id')`
   Result: `[mycrm_id => nodifi_individual_id, ...]`
2. Chunk `mycrm_id` values into batches of 400
3. SOQL (RecordType filter avoids collisions with Organisation accounts):
    ```sql
    SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
           LastModifiedById, Related_Account__r.MyCRM_ID__c
    FROM File_Note__c
    WHERE Related_Account__r.RecordType.Name = 'Individual'
      AND Related_Account__r.MyCRM_ID__c IN ('mycrm_id1', ...)
    ```
4. Map Related_Account**r.MyCRM_ID__c → Individual ID
5. Create Notes

---

### Phase D — Organisation Notes (via Account)

**Source**: File_Note__c.Related_Account__c where Account.RecordType.Name = 'Organisation'
**Match**:

- Primary: Account.NodifiID__c = organisations.external_id
- Fallback: Account.MyCRM_ID__c = organisations.mycrm_id

**Nodifi type**: `noteable_type = 'organisations'`

Same sub-phase pattern as Phase C, with:

- `Organisation::where('owning_broker_group_id', $groupId)`
- RecordType filter `= 'Organisation'` in the MyCRM fallback query
- D2 likewise scopes to `whereNotNull('mycrm_id')->whereNull('external_id')` to avoid re-querying Organisations already covered by D1

---

### Phase E — Individual Notes (via Contact)

**Source**: File_Note__c.Related_Contact__c
**Match**:

- Primary: Contact.NodifiID__c = individuals.external_id
- Fallback: Contact.MyCRMID__c = individuals.mycrm_id
  (Note: field name is `MyCRMID__c`on Contact, vs`MyCRM_ID__c` on Account)

**Nodifi type**: `noteable_type = 'individuals'`

Same sub-phase pattern as Phase C, using Related_Contact__c and Related_Contact**r.MyCRMID__c. E2 likewise scopes to `whereNotNull('mycrm_id')->whereNull('external_id')` to avoid re-querying Individuals already covered by E1.

---

## Field Mapping

| Salesforce Field           | notes Column  | Notes                                                                       |
| -------------------------- | ------------- | --------------------------------------------------------------------------- |
| Id                         | external_id   | Deduplication key; unique constraint                                        |
| Subject__c                 | subject       | Nullable                                                                    |
| Note_Body__c               | content       | Stored raw; the `content` accessor strips HTML/unicode on read              |
| Is_Public__c               | public        | Boolean                                                                     |
| CreatedById                | created_by_id | Resolved via users.nodificrm_id; fallback = group app manager               |
| CreatedDate                | created_at    | Preserves original SF timestamp                                             |
| LastModifiedById           | updated_by_id | Resolved via users.nodificrm_id using the same map as CreatedById; nullable |
| Resolved entity ID         | noteable_id   | Polymorphic                                                                 |
| Resolved entity type alias | noteable_type | Polymorphic morph alias                                                     |

**Not mapped**: `is_scratchpad` (defaults to `false`), `updated_at` (set to import time).

---

## created_by_id / updated_by_id Resolution

Both `created_by_id` (non-nullable FK) and `updated_by_id` (nullable FK) are resolved from the same SF User map. The map is built lazily per chunk — so users seen in earlier chunks are not re-fetched, but new SF User IDs encountered in later chunks are resolved and merged in.

1. **Initialise** an empty map at command start: `$sfUserMap = []` (SF UserId → Nodifi User ID)
2. **Per chunk**, collect the unique `CreatedById` and `LastModifiedById` values from the returned SF records
3. Diff against the existing map to find any SF User IDs not yet resolved
4. For new IDs only, query SF: `SELECT Id, NodifiUserId__c FROM User WHERE Id IN ('new_id1', ...)`
5. Look up the corresponding Nodifi users: `User::whereIn('nodificrm_id', $newNodifiUserIds)->pluck('id', 'nodificrm_id')`
6. Merge the newly resolved entries back into `$sfUserMap` — subsequent chunks reuse them without re-querying

`updated_by_id` is set to the resolved Nodifi user for `LastModifiedById`, or left `null` if no match is found (it is nullable).

**Fallback for created_by_id** (when `CreatedById` has no matching Nodifi user):

```php
User::whereHas('groups', fn ($q) => $q->where('groups.id', $groupId))
    ->whereHas('roles', fn ($q) => $q->where('roles.id', '4-1'))
    ->first()
```

Role `4-1` = `group-app-manager`.

---

## Salesforce Pagination

The SF REST API returns a maximum of 2,000 records per query response. When a result set exceeds this, the response includes `"done": false` and a `nextRecordsUrl` string.

**Implementation**: A small Saloon `Request` class `QueryMoreRequest` that GETs the `nextRecordsUrl` path directly from the connector. The command wraps `executeQueryRaw()` in a helper method that loops until `done: true`, collecting all records before processing.

```php
private function fetchAll(string $soql): array
{
    $result = $this->salesforce->executeQueryRaw($soql);
    $records = $result['records'];

    while (! $result['done']) {
        $result = $this->queryMore($result['nextRecordsUrl']);
        $records = array_merge($records, $result['records']);
    }

    return $records;
}
```

---

## Idempotency / Deduplication

Before inserting each note:

- Check `Note::where('external_id', $sfId)->exists()`
- To avoid N+1 queries, pre-load existing `external_id` values for the current batch:
    ```php
    $existing = Note::whereIn('external_id', $sfIds)->pluck('external_id')->flip();
    ```
- Skip any SF record whose ID is in `$existing` (counted as "already imported" in the summary)

In dry-run mode the same check runs, so the summary accurately reflects what a real run would do.

---

## Output & Logging

**Dry-run banner**: printed prominently at the start if running in dry-run mode.

**Progress**: one progress bar per import phase, advancing per SF record batch.

**Summary table** (printed at completion):

```
+----------------+-----------+----------------+-----------+
| Entity Type    | Imported  | Already Exists | Unmatched |
+----------------+-----------+----------------+-----------+
| applications   | 12,450    | 0              | 42        |
| leads          | 6,210     | 0              | 88        |
| individuals    | 1,834     | 0              | 11,930    |
| organisations  | 2,150     | 0              | 22,684    |
+----------------+-----------+----------------+-----------+
| TOTAL          | 22,644    | 0              | 34,744    |
+----------------+-----------+----------------+-----------+
```

In dry-run mode the "Imported" column is labelled "Would Import" to make the distinction clear.

**Unmatched SF IDs**: written via `Log::warning()` with the File_Note__c.Id and the reason (e.g. `no_application_found`, `no_individual_found`, `no_mycrm_match`).

**Dry-run reminder**: if the run completed in dry-run mode, a final line reminds the user to re-run with `--commit` to write.

---

## Usage

```bash
# Preview what would be imported for a group (default — no writes)
php artisan app:import-salesforce-file-notes {groupId}

# Commit the import for a group
php artisan app:import-salesforce-file-notes {groupId} --commit

# Expected to run after the individual/organisation reconciliation:
# php artisan app:reconcile-application-contacts {groupId}
# php artisan app:import-salesforce-file-notes {groupId} --commit
```

---

## Assumptions & Edge Cases

- **Multiple relationship fields set**: A File_Note__c could theoretically have more than one relationship field populated. The import phases process each field independently, and the `external_id` unique constraint prevents double-importing the same SF record.
- **Account RecordType = null**: 6 accounts have no RecordType (per aggregate query). These will not be matched by either the Individual or Organisation phase and will be logged as unmatched.
- **Note_Body__c HTML content**: The `Note` model's `content` mutator strips HTML on write. Raw HTML from SF (e.g. `<ul>`, `<p>`, `<b>` tags) will be stored as plain text, consistent with how all other notes are stored.
- __created_by_id fallback**: If the group has no user with role `4-1`, the command aborts with a clear error message rather than creating notes with an invalid FK.
- __createdDate casting**: SF returns ISO 8601 format (`2025-06-13T06:32:48.000+0000`). This is parsed with `Illuminate\Support\Date::parse()` before assigning to `created_at`.
- **Observer suppression**: The `NoteObserver` fires webhooks on `Note::created`. Since this is a bulk historical import, `Note::withoutEvents()` is used to suppress observer side-effects during import.
- **Group scoping**: The command only fetches Nodifi entities for the specified `groupId`. Notes attached to SF records belonging to a different group's entities will not be imported in this run — they will be picked up when that group's import runs.
- **Re-running after reconciliation**: Because matching improves as `external_id` and `mycrm_id` are populated by the reconciliation command, running the import again after a subsequent reconciliation will pick up previously unmatched notes. The `external_id` uniqueness check ensures already-imported notes are not duplicated.
