import { ActionsMenu, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { DateFormat } from '@/constants';
import { useCreateCreditPaper, useCreditPapers, useDeleteCreditPaper } from '@/hooks';
import { useNotifications } from '@/providers';
import { Add, DeleteOutlined, DownloadOutlined, EditOutlined, VisibilityOutlined } from '@mui/icons-material';
import {
  Chip,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TablePagination,
  TableRow,
  Typography,
} from '@mui/material';
import { format } from 'date-fns';
import { ReactElement, useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const CreditPapersIndex = (): ReactElement => {
  const navigate = useNavigate();
  const { application } = useParams();
  const [page, setPage] = useState(1);
  const [rowsPerPage, setRowsPerPage] = useState(25);
  const {
    data: creditPapers,
    total,
    perPage,
    hasNextPage,
    hasPreviousPage,
    isSuccess,
  } = useCreditPapers(page, rowsPerPage, application, { useErrorBoundary: true });
  const { mutate: createCreditPaper } = useCreateCreditPaper();
  const { mutate: deleteCreditPaper } = useDeleteCreditPaper();
  const notification = useNotifications();

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Credit Paper',
        onClick: () => {
          createCreditPaper(
            {
              application,
            },
            {
              onSuccess: (creditPaper) => navigate(`./${creditPaper.id}/edit`),
              onError: () =>
                notification.addNotification({
                  title: 'Failed to create credit paper',
                  severity: 'error',
                }),
            }
          );
        },
        icon: Add,
      },
    ];
  }, [application, createCreditPaper, navigate, notification]);

  const handleClickRow = (creditPaper: string, isDraft: boolean) => {
    if (isDraft) {
      return navigate(`./${creditPaper}/edit`);
    }

    navigate(`./${creditPaper}`);
  };

  // const handleDuplicateCreditPaper = useCallback(
  //   (creditPaper: string) => {
  //     navigate(`./${creditPaper}/duplicate`);
  //   },
  //   [navigate]
  // );

  const handleDeleteCreditPaper = useCallback(
    (creditPaper: string) => {
      deleteCreditPaper(
        {
          application,
          creditPaper,
        },
        {
          onError: () =>
            notification.addNotification({
              title: 'Failed to delete credit paper',
              severity: 'error',
            }),
        }
      );
    },
    [application, deleteCreditPaper, notification]
  );

  const referenceActions = useCallback(
    (creditPaper: string) => {
      return [
        {
          icon: VisibilityOutlined,
          title: 'View',
          onClick: () => navigate(`./${creditPaper}`),
        },
        // {
        //   icon: ContentCopyOutlined,
        //   title: 'Duplicate',
        //   onClick: () => handleDuplicateCreditPaper(creditPaper),
        // },
        {
          icon: DownloadOutlined,
          title: 'Download',
          onClick: () => navigate(`./${creditPaper}`),
        },
        {
          icon: DeleteOutlined,
          title: 'Delete',
          onClick: () => handleDeleteCreditPaper(creditPaper),
        },
      ];
    },
    [handleDeleteCreditPaper, navigate]
  );

  const referenceActionsDraft = useCallback(
    (creditPaper: string) => {
      return [
        {
          icon: EditOutlined,
          title: 'Edit',
          onClick: () => navigate(`./${creditPaper}/edit`),
        },
        // {
        //   icon: ContentCopyOutlined,
        //   title: 'Duplicate',
        //   onClick: () => handleDuplicateCreditPaper(creditPaper),
        // },
        {
          icon: DeleteOutlined,
          title: 'Delete',
          onClick: () => handleDeleteCreditPaper(creditPaper),
        },
      ];
    },
    [handleDeleteCreditPaper, navigate]
  );

  return (
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Credit Papers'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <TableContainer>
          <Table id="scenarios">
            <TableHead>
              <TableRow>
                <TableCell>Name</TableCell>
                <TableCell width={300}>Last Modified</TableCell>
                <TableCell width={60}></TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {isSuccess && creditPapers?.data.length ? (
                creditPapers.data.map((creditPaper) => (
                  <TableRow
                    key={creditPaper.id}
                    onClick={() => handleClickRow(creditPaper.id, creditPaper.isDraft)}
                    sx={{
                      '&:last-child': {
                        '& .MuiTableCell-root': {
                          borderBottom: 'none',
                        },
                      },
                    }}
                  >
                    <TableCell>
                      <Stack direction="row" spacing={1}>
                        <Typography>{creditPaper.name}</Typography>

                        {creditPaper.isDraft && <Chip size="small" variant="light" color="info" label="Draft" />}
                      </Stack>
                    </TableCell>
                    <TableCell>
                      <Typography>{format(creditPaper.updatedAt, DateFormat.DAY_MONTH_YEAR)}</Typography>
                    </TableCell>
                    <TableCell size={'small'}>
                      <ActionsMenu
                        actions={
                          creditPaper.isDraft ? referenceActionsDraft(creditPaper.id) : referenceActions(creditPaper.id)
                        }
                      />
                    </TableCell>
                  </TableRow>
                ))
              ) : (
                <TableRow>
                  <TableCell colSpan={12}>
                    <Typography align={'center'}>No credit papers found.</Typography>
                  </TableCell>
                </TableRow>
              )}
            </TableBody>
          </Table>
          <TablePagination
            count={total}
            page={page - 1}
            component={'div'}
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
      </PageContent>

      <PageActions
        tertiaryAction={{
          text: 'Back',
          buttonProps: {
            variant: 'light',
          },
          onClick: () => navigate('../scenarios'),
        }}
      />
    </PageContainer>
  );
};
