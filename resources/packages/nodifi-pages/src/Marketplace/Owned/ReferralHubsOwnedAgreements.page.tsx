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
import { marketplace as paths } from '@nodifi/paths/shared/marketplace.paths';
import { systemManagement as systemManagementPaths } from '@nodifi/paths/shared/systemManagement.paths';
import { EnumsCrm } from '@nodifi/types';
import {
  AgreementStatusChip,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SearchField,
  useCurrentUser,
  useDebounce,
  useGetOwnedReferralHubAgreements,
} from '@nodifi/ui';
import { useCallback, useState } from 'react';
import { useNavigate } from 'react-router';

const ReferralHubsOwnedAgreements = () => {
  const [page, setPage] = useState(1);
  const [rowsPerPage, setRowsPerPage] = useState(10);
  const [searchTerm, setSearchTerm] = useState('');
  const { data: currentUser } = useCurrentUser();
  const debouncedSearchTermState = useDebounce(searchTerm, 500);

  const {
    data: agreements,
    total,
    perPage,
    hasNextPage,
    hasPreviousPage,
  } = useGetOwnedReferralHubAgreements(page, rowsPerPage, debouncedSearchTermState, { throwOnError: true });

  const navigate = useNavigate();

  const handleChange = useCallback(
    (text: string) => {
      setSearchTerm(text);
    },
    [setSearchTerm]
  );

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              label="Back"
              buttonProps={{ onClick: () => navigate(systemManagementPaths.systemManagement.href()) }}
              hide={currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM}
            />
          }
          title={`Referral Agreements`}
        />
      </PageHeader>

      <PageContent>
        <SearchField
          onSearch={handleChange}
          endInputAdornment={
            <Stack direction={'row'} spacing={2} alignItems={'center'} justifyContent={'space-between'}>
              <Typography variant="small" noWrap>
                {total ?? '0'}
                {total === 1 ? ' Result' : ' Results'}
              </Typography>
            </Stack>
          }
        />

        <TableContainer sx={{ flex: 1 }}>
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
              {agreements?.data.length ? (
                agreements?.data.map((agreement, index) => (
                  <TableRow
                    key={`${agreement.group.name}-${index}`}
                    onClick={() => navigate(paths.marketplace.owned.agreement.href(agreement.id))}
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

export default ReferralHubsOwnedAgreements;
