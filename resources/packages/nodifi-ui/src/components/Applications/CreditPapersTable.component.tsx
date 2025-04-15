import ContentCopy from '@mui/icons-material/ContentCopy';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import EditOutlined from '@mui/icons-material/EditOutlined';
import VisibilityOutlined from '@mui/icons-material/VisibilityOutlined';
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
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { DateFormat } from '../../constants';
import {
  useApplication,
  useCreditPapers,
  useDeleteCreditPaper,
  useDuplicateCreditPaper,
  useIncludesApplicationPath,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { ActionsMenu } from '../common/ActionsMenu.component';

export const CreditPapersTable = () => {
  const [page, setPage] = useState(1);
  const [rowsPerPage, setRowsPerPage] = useState(10);

  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { mutate: deleteCreditPaper } = useDeleteCreditPaper();
  const { mutate: duplicateCreditPaper } = useDuplicateCreditPaper();
  const includesApplicationPath = useIncludesApplicationPath();

  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const {
    data: creditPapers,
    total,
    perPage,
    hasNextPage,
    hasPreviousPage,
    isSuccess,
  } = useCreditPapers(page, rowsPerPage, application, { useErrorBoundary: true });

  const basePath = useMemo(() => {
    return includesApplicationPath ? '.' : `../${applicationData?.applicationFormType}/credit-papers`;
  }, [applicationData, includesApplicationPath]);

  const handleClickRow = (creditPaper: App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperListData) => {
    if (!creditPaper.isDraft) {
      return navigate(`${basePath}/${creditPaper.id}/existing`);
    }

    return navigate(`${basePath}/${creditPaper.id}/edit`);
  };

  const handleDuplicateCreditPaper = useCallback(
    (id: string) => {
      if (!application || !id) {
        return addNotification({
          title: 'Failed to duplicate credit paper',
          severity: 'error',
        });
      }

      duplicateCreditPaper(
        {
          application,
          creditPaper: id,
        },
        {
          onError: () =>
            addNotification({
              title: 'Failed to duplicate credit paper',
              severity: 'error',
            }),
        }
      );
    },
    [addNotification, application, duplicateCreditPaper]
  );

  const handleDeleteCreditPaper = useCallback(
    (creditPaper: string) => {
      deleteCreditPaper(
        {
          application,
          creditPaper,
        },
        {
          onError: () =>
            addNotification({
              title: 'Failed to delete credit paper',
              severity: 'error',
            }),
        }
      );
    },
    [application, deleteCreditPaper, addNotification]
  );

  const creditPaperActions = useCallback(
    (creditPaper: App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperListData) => {
      return [
        creditPaper.isDraft
          ? { icon: EditOutlined, title: 'Edit', onClick: () => navigate(`${basePath}/${creditPaper.id}/edit`) }
          : {
              icon: VisibilityOutlined,
              title: 'View',
              onClick: () => navigate(`${basePath}/${creditPaper.id}/existing`),
            },
        {
          icon: ContentCopy,
          title: 'Duplicate',
          onClick: () => handleDuplicateCreditPaper(creditPaper.id),
        },
        {
          icon: DeleteOutlined,
          title: 'Delete',
          onClick: () => handleDeleteCreditPaper(creditPaper.id),
        },
      ];
    },
    [handleDuplicateCreditPaper, navigate, basePath, handleDeleteCreditPaper]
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
                onClick={() => handleClickRow(creditPaper)}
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
                    {!creditPaper.isDraft && <Chip label={'PDF'} color={'info'} variant={'light'} size="small" />}
                  </Stack>
                </TableCell>
                <TableCell>
                  <Typography>{format(creditPaper.updatedAt, DateFormat.DAY_MONTH_YEAR)}</Typography>
                </TableCell>
                <TableCell size={'small'}>
                  <ActionsMenu actions={creditPaperActions(creditPaper)} />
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
