import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Autocomplete, Box, Stack, TextField, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { DateFormat, Modal } from '../../constants';
import { useModal } from '../../hooks';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { TableActions } from '../common/TableActions.component';
import { ArchiveIndividualDialog } from './ArchiveIndividualDialog.component';

export const IndividualsList = ({
  individuals = [],
  isLoading,
  showSearchBar = true,
  showCheckboxes = true,
}: {
  individuals: App.Crm.Individuals.Data.Responses.IndividualRowData[];
  isLoading: boolean;
  showSearchBar?: boolean;
  showCheckboxes?: boolean;
}) => {
  const navigate = useNavigate();
  const [selectAll, setSelectAll] = useState(false);
  const [selectedIndividuals, setSelectedIndividuals] = useState<
    App.Crm.Individuals.Data.Responses.IndividualRowData[]
  >([]);
  const [selectedIndividual, setSelectedIndividual] = useState<App.Crm.Individuals.Data.Responses.IndividualRowData>();
  const [openArchiveDialog] = useModal(Modal.ArchiveIndividualDialog);

  const isAllItemsSelected = useMemo(
    () => selectedIndividuals.length === individuals.length && individuals.length > 0,
    [selectedIndividuals, individuals]
  );

  const selectionColumn = useMemo<ColumnDef<App.Crm.Individuals.Data.Responses.IndividualRowData, unknown>[]>(
    () => (showCheckboxes ? [createSelectionColumn()] : []),
    [showCheckboxes]
  );

  const handleClickIndividual = useCallback(
    (individual: App.Crm.Individuals.Data.Responses.IndividualRowData) => navigate(`/individuals/${individual.id}`),
    [navigate]
  );

  const handleClickArchive = useCallback(
    (individual: App.Crm.Individuals.Data.Responses.IndividualRowData) => {
      setSelectedIndividual(individual);
      openArchiveDialog();
    },
    [setSelectedIndividual, openArchiveDialog]
  );

  const columnHelper = createColumnHelper<App.Crm.Individuals.Data.Responses.IndividualRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Individuals.Data.Responses.IndividualRowData, any>[]>(
    () => [
      ...selectionColumn,
      columnHelper.accessor('name', {
        header: 'Name',
        minSize: 250,
      }),
      columnHelper.accessor('phone', {
        header: 'Phone',
        size: 200,
      }),
      columnHelper.accessor('email', {
        header: 'Email',
        size: 250,
      }),
      columnHelper.accessor('roles', {
        header: 'Role',
        size: 200,
        cell: (context) => <Typography>{context.row.original.roles.join(',')}</Typography>,
      }),
      columnHelper.accessor('createdAt', {
        header: 'Created',
        size: 180,
        cell: (context) => (
          <Typography variant="small" noWrap>
            {context.row.original.createdAt
              ? format(context.row.original.createdAt, DateFormat.DAY_MONTH_YEAR_TIME)
              : '-'}
          </Typography>
        ),
      }),
      columnHelper.accessor('updatedAt', {
        header: 'Updated',
        size: 180,
        cell: (context) => (
          <Typography variant="small" noWrap>
            {context.row.original.updatedAt
              ? format(context.row.original.updatedAt, DateFormat.DAY_MONTH_YEAR_TIME)
              : '-'}
          </Typography>
        ),
      }),
      columnHelper.accessor('isArchived', {
        header: '',
        size: 10,
        cell: (context) =>
          context.row.original.isArchived && (
            <Stack>
              <Tooltip title={'Archived'} placement={'top'}>
                <Inventory2Outlined color={'warning'} fontSize={'small'} />
              </Tooltip>
            </Stack>
          ),
      }),
      createActionsDisplayColumn({
        getMenuItems: (row: App.Crm.Individuals.Data.Responses.IndividualRowData) => [
          {
            title: 'View',
            onClick: () => handleClickIndividual(row),
          },
          {
            title: t('archiveText', { ns: 'newCrm', context: String(row.isArchived) }),
            onClick: () => handleClickArchive(row),
          },
        ],
      }),
    ],
    [columnHelper, handleClickIndividual, handleClickArchive, selectionColumn]
  );

  return (
    <>
      {showSearchBar && (
        <Stack direction={'row'} spacing={2} mb={2} px={2}>
          <Box width={300}>
            <Autocomplete
              value={'All Individuals'}
              isOptionEqualToValue={(option, value) => value === option}
              options={['All Individuals', 'All Introducers', 'Upcoming Birthdays']}
              renderInput={(params) => <TextField {...params} placeholder="Select" />}
            />
          </Box>
          <TextField
            fullWidth
            placeholder="Search this list"
            onChange={() => true}
            onKeyDown={(e) => e.key === 'Enter' && true}
            slotProps={{ input: { startAdornment: <SearchOutlined sx={{ color: 'text.secondary' }} /> } }}
          />
        </Stack>
      )}
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'individuals-list-table',
          },
        }}
        data={individuals}
        columns={columns}
        onChangeSelectedRows={setSelectedIndividuals}
        isSelectAll={selectAll}
        isLoading={isLoading}
        rowConfig={{
          onClickRow: (row: App.Crm.Individuals.Data.Responses.IndividualRowData) => handleClickIndividual(row),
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
        itemsSelected={selectedIndividuals.length}
        selectAllAction={{
          text: `${isAllItemsSelected ? 'Unselect' : 'Select'} all ${individuals.length} items`,
          buttonProps: { variant: 'text', color: 'primary', disabled: individuals.length === 0 },
          onClick: () => setSelectAll(!selectAll),
        }}
      />
      <ArchiveIndividualDialog individual={selectedIndividual} />
    </>
  );
};
