import { PageContainer, PageContent, SearchField } from '@/components';
import { useGetOwnedReferralHubAgreements } from '@/hooks';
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
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';

export const ReferralHubsOwnedAgreements = () => {
  const [page, setPage] = useState(1);
  const [rowsPerPage, setRowsPerPage] = useState(10);
  const [searchTerm, setSearchTerm] = useState('');
  const {
    data: agreements,
    total,
    perPage,
    hasNextPage,
    hasPreviousPage,
  } = useGetOwnedReferralHubAgreements(page, rowsPerPage);

  const navigate = useNavigate();

  const handleChange = useCallback(
    (text: string) => {
      setSearchTerm(text);
    },
    [setSearchTerm]
  );

  const filteredBySearchTerm = useMemo(
    () =>
      agreements?.data.filter((agreement) =>
        agreement.group.name.toLowerCase().trim().includes(searchTerm.toLowerCase().trim())
      ),
    [agreements?.data, searchTerm]
  );

  const resultsCount = useMemo(() => filteredBySearchTerm?.length, [filteredBySearchTerm]);

  return (
    <PageContainer size="lg">
      <PageContent>
        <SearchField
          onSearch={handleChange}
          endInputAdornment={
            <Stack direction={'row'} spacing={2} alignItems={'center'} justifyContent={'space-between'}>
              <Typography variant="small" noWrap>
                {resultsCount ?? '0'}
                {resultsCount === 1 ? ' Result' : ' Results'}
              </Typography>
            </Stack>
          }
        />

        <TableContainer sx={{ flex: 1 }}>
          <Table>
            <TableHead>
              <TableRow>
                <TableCell>Group</TableCell>
                <TableCell width={120}>Active From</TableCell>
                <TableCell width={120}>Active To</TableCell>
                <TableCell width={120}>Status</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {filteredBySearchTerm?.length ? (
                filteredBySearchTerm?.map((agreement, index) => (
                  <TableRow
                    key={`${agreement.group.name}-${index}`}
                    onClick={() => navigate(`/referral-hubs/owned/${agreement.id}`)}
                  >
                    <TableCell>{agreement.group.name}</TableCell>
                    <TableCell>
                      <Typography>{agreement.executedAt}</Typography>
                    </TableCell>
                    <TableCell></TableCell>
                    <TableCell>
                      <Chip
                        label={'Agreement Active'}
                        sx={(theme) => ({
                          backgroundColor: theme.palette.success.lighter,
                          color: theme.palette.success.main,
                        })}
                        size="small"
                      />
                    </TableCell>
                  </TableRow>
                ))
              ) : (
                <TableRow>
                  <TableCell colSpan={12}>
                    <Typography align={'center'}>No agreements found.</Typography>
                  </TableCell>
                </TableRow>
              )}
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
      </PageContent>
    </PageContainer>
  );
};
