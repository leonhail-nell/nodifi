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
import { CoPilotIcon } from '../common/Icons/CoPilotIcon.component';
import { LenderLogo } from '../common/LenderLogo.component';
import { SortableHeadCell, SortableTableHead } from '../common/SortableTableHead.component';
import dealsData from './dealsListMockData.json';
import { TableActions } from './TableActions.component';

type applicationType = {
  guid: number;
  isCoPilot?: boolean;
  name: string;
  owner: {
    name: string;
  };
  product: string;
  statusStage: string;
  lender: {
    name: string;
    slug: string;
  };
  requiredLoanAmount: {
    currency: string;
  };
  isArchived: boolean;
  createdAt: string;
  updatedAt: string;
};

type DealActionsProps = {
  title: string;
  onClick: (application: applicationType) => void;
};

const DealsRow = memo(
  ({
    application,
    actions,
    onRowClick,
  }: {
    application: applicationType;
    actions: DealActionsProps[];
    onRowClick: (application: applicationType) => void;
  }) => {
    const isSelected = false;
    const wrappedApplicationActions = actions.map((action) => ({
      title: action.title,
      onClick: () => action.onClick(application),
    }));

    return (
      <TableRow onClick={() => onRowClick(application)}>
        <TableCell sx={{ paddingRight: 0, paddingLeft: 1 }}>
          <Checkbox color="primary" sx={(theme) => ({ padding: theme.spacing(0.5) })} checked={isSelected} />
        </TableCell>
        <TableCell sx={{ maxWidth: 250 }}>
          <Stack direction={'row'} spacing={1} alignItems={'center'}>
            {application.isCoPilot && (
              <Tooltip title={'Co-Pilot Application'} placement={'top'}>
                <CoPilotIcon />
              </Tooltip>
            )}
            <Typography noWrap>{application.name}</Typography>
          </Stack>
        </TableCell>
        <TableCell sx={{ maxWidth: 150 }}>
          <Typography noWrap>{application.owner?.name}</Typography>
        </TableCell>
        <TableCell>{application.product}</TableCell>
        <TableCell>{application.statusStage}</TableCell>
        <TableCell>
          <Stack direction={'row'} alignItems={'center'}>
            {application.lender && (
              <LenderLogo slug={application.lender.slug} name={application.lender.name} maxWidth={100} maxHeight={20} />
            )}
          </Stack>
        </TableCell>
        <TableCell align={'right'}>{application.requiredLoanAmount.currency}</TableCell>
        <TableCell>{application.createdAt ? format(application.createdAt, DateFormat.DAY_MONTH_YEAR) : ''}</TableCell>
        <TableCell>{application.updatedAt ? format(application.updatedAt, DateFormat.DAY_MONTH_YEAR) : ''}</TableCell>
        <TableCell size={'small'} width={80}>
          <Stack direction={'row'} spacing={2} alignItems={'center'} justifyContent={'space-between'}>
            {application.isArchived ? (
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

export const DealsList = ({ searchable = false }: { searchable: boolean }) => {
  const navigate = useNavigate();
  const [order, setOrder] = useState<Order>('asc');
  const [orderKey, setOrderKey] = useState<SortableFields>('created_at');

  const handleClickDeal = useCallback(
    (application: applicationType) => navigate(`/v2/applications/${application.guid}`),
    [navigate]
  );

  const handleChangeAssignee = useCallback((application: applicationType) => {
    console.log('Change Assignee for application:', application);
  }, []);

  const handleDuplicateApplication = useCallback((application: applicationType) => {
    console.log('Duplicate application:', application);
  }, []);

  const dealActions = useMemo(() => {
    return [
      {
        title: 'View',
        onClick: handleClickDeal,
      },
      {
        title: 'Change Assignee',
        onClick: handleChangeAssignee,
      },
      {
        title: 'Duplicate',
        onClick: handleDuplicateApplication,
      },
    ];
  }, [handleClickDeal, handleChangeAssignee, handleDuplicateApplication]);

  const isLoading = false;

  const handleRequestSort = (_event: React.MouseEvent<unknown>, property: SortableFields) => {
    const sortField = property;
    const isAsc = orderKey === sortField && order === 'asc';
    setOrder(isAsc ? 'desc' : 'asc');
    setOrderKey(sortField);
  };

  const headCells: SortableHeadCell<SortableFields>[] = [
    {
      label: 'Application Name',
    },
    {
      label: 'Assigned To',
    },
    {
      label: 'Product',
      props: { sx: { minWidth: 200 } },
    },
    {
      label: 'Status & Stage',
      props: { sx: { minWidth: 250 } },
    },
    {
      label: 'Lender',
      props: { sx: { minWidth: 150 } },
    },
    {
      label: 'Required Amount',
      props: { align: 'right', sx: { minWidth: 150 } },
    },
    {
      id: 'created_at',
      label: 'Created',
      sortable: true,
    },
    {
      id: 'updated_at',
      label: 'Updated',
      sortable: true,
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
              options={['Recently Viewed', 'All Applications', 'My Applications']}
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
            ) : dealsData?.data.length === 0 ? (
              <TableRow key={'no-data-row'}>
                <TableCell colSpan={9}>
                  <Stack direction={'row'} spacing={2} alignItems={'center'} width={'100%'} p={1}>
                    <Typography>No applications found</Typography>
                  </Stack>
                </TableCell>
              </TableRow>
            ) : (
              dealsData?.data.map((application) => (
                <DealsRow
                  key={application.guid}
                  application={application}
                  actions={dealActions}
                  onRowClick={handleClickDeal}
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
