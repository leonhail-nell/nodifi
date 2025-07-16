import Add from '@mui/icons-material/Add';
import DeleteOutlineSharp from '@mui/icons-material/DeleteOutlineSharp';
import Settings from '@mui/icons-material/Settings';
import {
  Button,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TablePagination,
  TableRow,
} from '@mui/material';
import { EnumsApplicationsListProduct } from '@nodifi/types';
import { format } from 'date-fns';
import { MouseEvent, useCallback, useMemo, useState } from 'react';
import { DeleteDialog, PageContainer, PageHeader, PageTitle, PageTitleProps } from '../../components';
import { DateFormat, NodifiIntegrations } from '../../constants';
import { useApplications, useArchiveApplication, useEmbed, useFeatureAccess } from '../../hooks';
import { DefaultApplicationFilters } from '../../hooks/useApplications';
import { useNotifications } from '../../providers';

export const CommercialLendingIndex = () => {
  const [page, setPage] = useState(1);
  const [open, setOpen] = useState(false);
  const [rowsPerPage, setRowsPerPage] = useState(10);
  const [selectedApplication, setSelectedApplication] = useState<App.Data.Applications.ApplicationRowData>();
  const { isAccessible } = useFeatureAccess();

  const { addNotification } = useNotifications();

  const { embed } = useEmbed();

  const deleteApplication = useArchiveApplication();

  const { data, total, perPage, hasNextPage, hasPreviousPage } = useApplications(page, rowsPerPage, {
    filters: {
      ...DefaultApplicationFilters,
      product: {
        active: true,
        value: [EnumsApplicationsListProduct.Commercial],
      },
    },
  });

  const handleDeleteApplication = useCallback(() => {
    deleteApplication.mutate(
      { application: selectedApplication?.guid },
      {
        onSuccess: () => {
          addNotification({
            title: 'Successfully deleted application',
            severity: 'success',
          });
          setOpen(false);
        },
        onError: () => {
          addNotification({
            title: 'Failed to delete application',
            severity: 'error',
          });
          setOpen(false);
        },
      }
    );
  }, [selectedApplication, deleteApplication, addNotification]);

  const handleClickOpen = (application: App.Data.Applications.ApplicationRowData, event: MouseEvent) => {
    event.stopPropagation();
    setOpen(true);
    setSelectedApplication(application);
  };

  const handleClickCreditPaper = useCallback((application: string) => {
    window.location.href = `/v2/applications/${application}`;
  }, []);

  const pageActions: PageTitleProps['actions'] = useMemo(() => {
    if (embed === NodifiIntegrations.mycrm && isAccessible('canViewGroups')) {
      return [
        {
          label: 'Branding Settings',
          icon: Settings,
          onClick: () => (window.location.href = '/settings/group'),
        },
      ];
    }

    if (!embed) {
      return [
        {
          label: 'Credit Paper',
          icon: Add,
          onClick: () => (window.location.href = '/credit-paper/create'),
        },
      ];
    }
  }, [embed, isAccessible]);

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="Credit Papers" actions={pageActions} />
      </PageHeader>

      <TableContainer sx={{ flex: 1 }}>
        <Table data-testid="creditPaper-table" stickyHeader>
          <TableHead>
            <TableRow>
              <TableCell>Name</TableCell>
              <TableCell>Owner</TableCell>
              <TableCell>Date Created</TableCell>
              <TableCell />
            </TableRow>
          </TableHead>
          <TableBody>
            {data?.data.map((application) => (
              <TableRow key={application.guid} onClick={() => handleClickCreditPaper(application.guid)}>
                <TableCell>{application.name}</TableCell>
                <TableCell>{application.owner?.name}</TableCell>
                <TableCell>
                  {application.createdAt ? format(application.createdAt, DateFormat.DAY_MONTH_YEAR) : ''}
                </TableCell>
                <TableCell size={'small'} width={60}>
                  <Button
                    variant={'text'}
                    onClick={(event) => handleClickOpen(application, event)}
                    sx={{ minWidth: 'auto', p: 0 }}
                  >
                    <DeleteOutlineSharp fontSize={'small'} color={'error'} />
                  </Button>
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
        <TablePagination
          count={total}
          page={page - 1}
          component="div"
          onPageChange={(_, page: number) => setPage(page + 1)}
          onRowsPerPageChange={(event) => setRowsPerPage(Number(event.target.value))}
          rowsPerPage={perPage}
          showFirstButton
          showLastButton
          slotProps={{
            actions: {
              nextButton: {
                disabled: !hasNextPage,
              },
              previousButton: {
                disabled: !hasPreviousPage,
              },
            },
          }}
        />
      </TableContainer>

      <DeleteDialog
        onDelete={handleDeleteApplication}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
        open={open}
        title={'Delete Credit Paper?'}
        description={`Are you sure you want to delete the credit paper ${selectedApplication?.name}?`}
        primaryActionText={'Delete Paper'}
      />
    </PageContainer>
  );
};
