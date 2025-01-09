import { ActionsMenu } from '@/components';
import { DateFormat } from '@/constants';
import { useApplication, useCreditPapers, useDeleteCreditPaper } from '@/hooks';
import { useNotifications } from '@/providers';
import { applicationPath } from '@/utils';
import { DeleteOutlined, DownloadOutlined, EditOutlined, VisibilityOutlined } from '@mui/icons-material';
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
import { useCallback, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const CreditPapersTable = () => {
  const [page, setPage] = useState(1);
  const [rowsPerPage, setRowsPerPage] = useState(10);

  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { mutate: deleteCreditPaper } = useDeleteCreditPaper();

  const navigate = useNavigate();
  const notification = useNotifications();

  const {
    data: creditPapers,
    total,
    perPage,
    hasNextPage,
    hasPreviousPage,
    isSuccess,
  } = useCreditPapers(page, rowsPerPage, application, { useErrorBoundary: true });

  const handleClickRow = (creditPaper: string, isDraft: boolean) => {
    if (isDraft) {
      return navigate(`../${applicationPath(applicationData)}/credit-papers/${creditPaper}/edit`);
    }

    navigate(`./${creditPaper}`);
  };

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
          onClick: () => navigate(`../${applicationPath(applicationData)}/credit-papers/${creditPaper}/edit`),
        },
        {
          icon: DeleteOutlined,
          title: 'Delete',
          onClick: () => handleDeleteCreditPaper(creditPaper),
        },
      ];
    },
    [handleDeleteCreditPaper, navigate, applicationData]
  );

  return (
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
  );
};
