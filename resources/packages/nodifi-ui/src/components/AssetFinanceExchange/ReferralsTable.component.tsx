import { Box, Stack, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { DashboardDefaultFilter, PageRowDefault } from '../../constants';
import { useDebounce, useFeatureAccess, usePaginatedReferrals } from '../../hooks';
import { DashboardFiltersType } from '../../types';
import { SearchField } from '../Forms/SearchField.component';
import { DashboardFilters } from './DashboardFilters.component';
import { DashboardTable } from './DashboardTable.component';

type ReferralsTableProps = {
  referralHubs: App.ReferralHubs.Data.ReferralHubData[];
  disablePartnerFilter?: boolean;
  disablePartnerColumn?: boolean;
  disableTypeColumn?: boolean;
};

export const ReferralsTable = ({
  referralHubs,
  disablePartnerFilter,
  disablePartnerColumn,
  disableTypeColumn,
}: ReferralsTableProps) => {
  const { isAccessible } = useFeatureAccess();
  const [searchTerm, setSearchTerm] = useState('');
  const [page, setPage] = useState(0);
  const [perPage, setPerPage] = useState(PageRowDefault);

  const defaultUserFilter = useMemo(() => {
    return {
      user: {
        active: isAccessible('canSelectAppOwnerOthers'),
        value: 'all',
      },
    };
  }, [isAccessible]);
  const [filter, setFilter] = useState<DashboardFiltersType>({
    ...DashboardDefaultFilter,
    ...defaultUserFilter,
  });

  const debouncedSearchFilter = useDebounce(searchTerm, 200);
  const { data, total } = usePaginatedReferrals(page, perPage, filter, debouncedSearchFilter);

  const handleClear = useCallback(
    () =>
      setFilter((prevFilter) => ({
        ...prevFilter,
        ...DashboardDefaultFilter,
        ...defaultUserFilter,
      })),
    [defaultUserFilter]
  );

  const handleChangeFilter = useCallback(
    (data: DashboardFiltersType) =>
      setFilter((prevFilter) => ({
        ...prevFilter,
        ...data,
      })),
    [setFilter]
  );

  return (
    <Box>
      <Typography variant={'h3'}>Deals</Typography>
      <SearchField
        onSearch={(value) => setSearchTerm(value)}
        endInputAdornment={
          <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
            <Typography variant="small" noWrap>
              {total} {total === 1 ? 'Result' : 'Results'}
            </Typography>
            <DashboardFilters
              filter={filter}
              onChange={handleChangeFilter}
              onClear={handleClear}
              referralHubs={referralHubs}
              showUserFilter={isAccessible('canSelectAppOwnerOthers')}
              disablePartnerFilter={disablePartnerFilter}
            />
          </Stack>
        }
      />
      <Box sx={{ width: '100%' }}>
        <DashboardTable
          page={page}
          perPage={perPage}
          onChangePage={setPage}
          onChangePerPage={setPerPage}
          total={total}
          referrals={data?.data ?? []}
          disablePartnerColumn={disablePartnerColumn}
          disableTypeColumn={disableTypeColumn}
        />
      </Box>
    </Box>
  );
};
