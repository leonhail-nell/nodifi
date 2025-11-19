import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import {
  Autocomplete,
  Box,
  Checkbox,
  CircularProgress,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableRow,
  TextField,
  Tooltip,
  Typography,
} from '@mui/material';
import { format } from 'date-fns';
import { memo, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { DateFormat } from '../../constants';
import { SortableFields } from '../../hooks/useApplications';
import { Order } from '../../types';
import { ActionsMenu } from '../common/ActionsMenu.component';
import { SortableHeadCell, SortableTableHead } from '../common/SortableTableHead.component';
import individualsData from './individualsListMockData.json';
import { TableActions } from './TableActions.component';

type individualType = {
  id: string;
  name: string;
  phone: string;
  email: string;
  role: string;
  isArchived: boolean;
  createdAt: string;
  updatedAt: string;
};

type IndividualActionsProps = {
  title: string;
  onClick: (individual: individualType) => void;
};

const IndividualsRow = memo(
  ({
    individual,
    actions,
    onRowClick,
  }: {
    individual: individualType;
    actions: IndividualActionsProps[];
    onRowClick: (individual: individualType) => void;
  }) => {
    const isSelected = false;
    const wrappedApplicationActions = actions.map((action) => ({
      title: action.title,
      onClick: () => action.onClick(individual),
    }));

    return (
      <TableRow onClick={() => onRowClick(individual)}>
        <TableCell sx={{ paddingRight: 0, paddingLeft: 1 }}>
          <Checkbox color="primary" sx={(theme) => ({ padding: theme.spacing(0.5) })} checked={isSelected} />
        </TableCell>
        <TableCell sx={{ maxWidth: 250 }}>
          <Typography noWrap variant="body2">
            {individual.name}
          </Typography>
        </TableCell>
        <TableCell sx={{ maxWidth: 150 }}>
          <Typography noWrap>{individual.phone}</Typography>
        </TableCell>
        <TableCell>{individual.email}</TableCell>
        <TableCell>{individual.role}</TableCell>
        <TableCell>
          <Typography variant="small">
            {individual.createdAt ? format(individual.createdAt, DateFormat.DAY_MONTH_YEAR_TIME) : ''}
          </Typography>
        </TableCell>
        <TableCell>
          <Typography variant="small">
            {individual.updatedAt ? format(individual.updatedAt, DateFormat.DAY_MONTH_YEAR_TIME) : ''}
          </Typography>
        </TableCell>
        <TableCell size={'small'} width={80}>
          <Stack direction={'row'} spacing={2} alignItems={'center'} justifyContent={'space-between'}>
            {individual.isArchived ? (
              <Tooltip title={'Archived'} placement={'top'}>
                <Inventory2Outlined color={'warning'} fontSize={'small'} />
              </Tooltip>
            ) : (
              <Box />
            )}
            <ActionsMenu actions={wrappedApplicationActions} />
          </Stack>
        </TableCell>
      </TableRow>
    );
  }
);

export const IndividualsList = ({ searchable = false }: { searchable: boolean }) => {
  const navigate = useNavigate();
  const [order, setOrder] = useState<Order>('asc');
  const [orderKey, setOrderKey] = useState<SortableFields>('created_at');

  const handleClickIndividual = useCallback(
    (individual: individualType) => navigate(`/v2/applications/${individual.id}`),
    [navigate]
  );

  const handleClickArchive = useCallback((individual: individualType) => {
    console.log('Archived: ', individual.name);
  }, []);

  const dealActions = useMemo(() => {
    return [
      {
        title: 'View',
        onClick: handleClickIndividual,
      },
      {
        title: 'Archive',
        onClick: handleClickArchive,
      },
    ];
  }, [handleClickIndividual, handleClickArchive]);

  const isLoading = false;

  const handleRequestSort = (_event: React.MouseEvent<unknown>, property: SortableFields) => {
    const sortField = property;
    const isAsc = orderKey === sortField && order === 'asc';
    setOrder(isAsc ? 'desc' : 'asc');
    setOrderKey(sortField);
  };

  const headCells: SortableHeadCell<SortableFields>[] = [
    {
      label: 'Name',
    },
    {
      label: 'Phone',
      props: { sx: { maxWidth: 200 } },
    },
    {
      label: 'Email',
      props: { sx: { maxWidth: 250 } },
    },
    {
      label: 'Role',
      props: { sx: { maxWidth: 250 } },
    },
    {
      id: 'created_at',
      label: 'Created',
      sortable: true,
      props: { sx: { maxWidth: 250 } },
    },
    {
      id: 'updated_at',
      label: 'Updated',
      sortable: true,
      props: { sx: { maxWidth: 250 } },
    },
    {
      label: '',
    },
  ];

  return (
    <>
      {searchable && (
        <Stack direction={'row'} spacing={2} mb={2} paddingX={2}>
          <Box width={300}>
            <Autocomplete
              value={'Recently Viewed'}
              isOptionEqualToValue={(option, value) => value === option}
              options={['Recently Viewed', 'All Individuals']}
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

      <TableContainer sx={{ flex: 1, maxHeight: { xs: '60vh', md: '70vh' } }}>
        <Table data-testid="deals-list-table" stickyHeader>
          <SortableTableHead
            order={order}
            orderKey={orderKey}
            onRequestSort={handleRequestSort}
            headCells={headCells}
            selectable
            onSelectAllClick={() => true}
          />
          <TableBody>
            {isLoading ? (
              <TableRow key={'loading-row'}>
                <TableCell colSpan={9}>
                  <Stack direction={'row'} alignItems={'center'} justifyContent={'center'} width={'100%'} p={1}>
                    <CircularProgress />
                  </Stack>
                </TableCell>
              </TableRow>
            ) : individualsData?.data.length === 0 ? (
              <TableRow key={'no-data-row'}>
                <TableCell colSpan={9}>
                  <Stack direction={'row'} spacing={2} alignItems={'center'} width={'100%'} p={1}>
                    <Typography>No applications found</Typography>
                  </Stack>
                </TableCell>
              </TableRow>
            ) : (
              individualsData?.data.map((individual) => (
                <IndividualsRow
                  key={individual.id}
                  individual={individual}
                  actions={dealActions}
                  onRowClick={handleClickIndividual}
                />
              ))
            )}
          </TableBody>
        </Table>
      </TableContainer>

      <TableActions
        primaryAction={{
          text: 'Edit',
          onClick: () => true,
          buttonProps: { variant: 'light', color: 'primary' },
        }}
        secondaryAction={{
          text: 'Archive',
          onClick: () => true,
          buttonProps: { variant: 'light', color: 'warning', startIcon: <Inventory2Outlined /> },
        }}
        tertiaryAction={{
          text: 'Bulk Edit',
          buttonProps: { variant: 'text', color: 'inherit' },
          onClick: () => false,
        }}
        itemsSelected={50}
        selectAllAction={{
          text: 'Select all 123,456 items',
          buttonProps: { variant: 'text', color: 'primary' },
          onClick: () => false,
        }}
      />
    </>
  );
};
