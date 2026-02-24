import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Autocomplete, Box, Stack, TextField } from '@mui/material';
import { organisations as paths } from '@nodifi/paths/shared/organisations.paths';
import { ColumnDef, RowSelectionState, createColumnHelper } from '@tanstack/react-table';
import { useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { TableActions } from '../common/TableActions.component';

interface DuplicateOrganisationListProps {
  searchable: boolean;
  organisations?: App.Crm.Organisations.Data.Responses.DuplicateData[];
  isFetching?: boolean;
  onSearch?: (searchTerm: string) => void;
}

export const DuplicateOrganisationList = ({
  searchable = false,
  organisations = [],
  isFetching,
  onSearch,
}: DuplicateOrganisationListProps) => {
  const navigate = useNavigate();
  const [searchValue, setSearchValue] = useState('');
  const [rowSelection, setRowSelection] = useState<RowSelectionState>({});
  const [selectedOrganisations, setSelectedOrganisations] = useState<
    App.Crm.Organisations.Data.Responses.DuplicateData[]
  >([]);
  const columnHelper = createColumnHelper<App.Crm.Organisations.Data.Responses.DuplicateData>();

  const isAllItemsSelected = useMemo(
    () => selectedOrganisations.length === organisations.length && organisations.length > 0,
    [selectedOrganisations, organisations]
  );

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Organisations.Data.Responses.DuplicateData, any>[]>(
    () => [
      createSelectionColumn(),
      columnHelper.accessor('name', {
        header: 'Name',
        size: 200,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('abn', {
        header: 'ABN',
        size: 200,
      }),
      columnHelper.accessor('acn', {
        id: 'acn',
        header: 'ACN',
        size: 150,
      }),
      createActionsDisplayColumn({
        getMenuItems: (org) => [
          {
            title: 'View',
            onClick: () => navigate(paths.organisations.organisation.href(org.id)),
          },
        ],
      }),
    ],
    [columnHelper, navigate]
  );

  return (
    <>
      {searchable && (
        <Stack direction={'row'} spacing={2} mb={2} paddingX={2}>
          <Box width={300}>
            <Autocomplete
              value={'Recently Viewed'}
              isOptionEqualToValue={(option, value) => value === option}
              options={['Recently Viewed', 'All Applications', 'My Applications']}
              renderInput={(params) => <TextField {...params} placeholder="Select" />}
            />
          </Box>
          <TextField
            fullWidth
            placeholder={'Search this list'}
            value={searchValue}
            onChange={(e) => {
              setSearchValue(e.target.value);
              onSearch?.(e.target.value);
            }}
            onKeyDown={(e) => e.key === 'Enter' && onSearch?.(searchValue)}
            slotProps={{ input: { startAdornment: <SearchOutlined sx={{ color: 'text.secondary' }} /> } }}
          />
        </Stack>
      )}

      <NodifiTable
        data={organisations ?? []}
        columns={columns}
        isLoading={isFetching}
        rowSelectionState={rowSelection}
        onRowSelectionStateChange={setRowSelection}
        onChangeSelectedRows={setSelectedOrganisations}
        rowConfig={{
          onClickRow: (row: App.Crm.Organisations.Data.Responses.DuplicateData) =>
            navigate(paths.organisations.organisation.href(row.id)),
        }}
      />

      <TableActions
        primaryAction={{
          text: 'Edit',
          onClick: () => true,
          buttonProps: { variant: 'light', color: 'primary', disabled: true },
        }}
        secondaryAction={{
          text: 'Archive',
          onClick: () => true,
          buttonProps: { variant: 'light', color: 'warning', startIcon: <Inventory2Outlined />, disabled: true },
        }}
        itemsSelected={50}
        selectAllAction={{
          text: `${isAllItemsSelected ? 'Unselect' : 'Select'} all ${organisations.length} items`,
          buttonProps: { variant: 'text', color: 'primary', disabled: organisations.length === 0 },
          onClick: () => {
            if (isAllItemsSelected) {
              setRowSelection({});
            } else {
              const allSelected: RowSelectionState = {};
              organisations.forEach((_, index) => {
                allSelected[index] = true;
              });
              setRowSelection(allSelected);
            }
          },
        }}
      />
    </>
  );
};
