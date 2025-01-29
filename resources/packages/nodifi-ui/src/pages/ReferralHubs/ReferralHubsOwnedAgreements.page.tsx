import {
  AgreementStatusChip,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SearchField,
} from '@/components';
import { useCurrentUser, useGetOwnedReferralHubAgreements } from '@/hooks';
import { EnumsCrm } from '@/types/enums';
import {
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
  const { data: currentUser } = useCurrentUser();
  const {
    data: agreements,
    total,
    perPage,
    hasNextPage,
    hasPreviousPage,
  } = useGetOwnedReferralHubAgreements(page, rowsPerPage, { useErrorBoundary: true });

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
      <PageHeader>
        <NavigationBack
          label="Back"
          buttonProps={{ onClick: () => navigate('../../system-management') }}
          hide={currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM}
        />
        <PageTitle title={`Referral Agreements`} />
      </PageHeader>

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

        <TableContainer sx={{ flex: 1 }} >
          <Table data-testid={'agreements-table'}>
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
                    onClick={() => navigate(`/marketplace/owned/${agreement.id}`)}
                  >
                    <TableCell>{agreement.group.name}</TableCell>
                    <TableCell>
                      <Typography>{agreement.executedAt}</Typography>
                    </TableCell>
                    <TableCell>
                      <Typography>{agreement.terminatedAt}</Typography>
                    </TableCell>
                    <TableCell>
                      <AgreementStatusChip agreementStatus={agreement.status} />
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
