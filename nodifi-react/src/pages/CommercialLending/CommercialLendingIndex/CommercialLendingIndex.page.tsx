import { PageContainer, PageHeader, PageTitle } from '@/components';
import { DateFormat } from '@/constants';
import { useApplications } from '@/hooks';
import { EnumsApplicationsApplicationList } from '@/types/enums';
import { Add } from '@mui/icons-material';
import { Table, TableBody, TableCell, TableContainer, TableHead, TablePagination, TableRow } from '@mui/material';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';

export const CommercialLendingIndex = () => {
  const [page, setPage] = useState(1);
  const [rowsPerPage, setRowsPerPage] = useState(10);

  const { data, total, perPage, hasNextPage, hasPreviousPage } = useApplications(
    page,
    rowsPerPage,
    EnumsApplicationsApplicationList.CommercialLending
  );

  const handleClickCreditPaper = useCallback((application: string) => {
    window.location.href = `/v2/applications/${application}`;
  }, []);

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Credit Paper',
        icon: Add,
        onClick: () => (window.location.href = '/credit-paper/create'),
      },
    ];
  }, []);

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
            </TableRow>
          </TableHead>
          <TableBody>
            {data?.data.map((application) => (
              <TableRow key={application.guid} onClick={() => handleClickCreditPaper(application.guid)}>
                <TableCell>{application.name}</TableCell>
                <TableCell>{application.ownerName}</TableCell>
                <TableCell>
                  {application.createdAt ? format(application.createdAt, DateFormat.DAY_MONTH_YEAR) : ''}
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
        <TablePagination
          count={total}
          page={page - 1}
          component="div"
          onPageChange={(_event: React.MouseEvent | null, page: number) => setPage(page + 1)}
          onRowsPerPageChange={(event: React.ChangeEvent) =>
            setRowsPerPage((event.target as unknown as { value: number; name: undefined }).value)
          }
          rowsPerPage={perPage}
          showFirstButton={true}
          showLastButton={true}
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
    </PageContainer>
  );
};
