import {
  DashboardFilters,
  DashboardTable,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
  SearchField,
} from '@/components';
import { DashboardDefaultFilter } from '@/constants';
import { useDebounce, usePaginatedReferrals } from '@/hooks';
import { DashboardFiltersType } from '@/types';
import { Dashboard } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';

export const DashboardIndex = () => {
  const [searchTerm, setSearchTerm] = useState('');
  const [page, setPage] = useState(0);
  const [perPage, setPerPage] = useState(10);
  const [filter, setFilter] = useState<DashboardFiltersType>(DashboardDefaultFilter);

  const debouncedSearchFilter = useDebounce(searchTerm, 200);
  const { data, total } = usePaginatedReferrals(page, perPage, filter, debouncedSearchFilter);

  const handleClear = useCallback(
    () =>
      setFilter((prevFilter) => ({
        ...prevFilter,
        ...DashboardDefaultFilter,
      })),
    [setFilter]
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
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitleWithIcon title={'Dashboard'} icon={Dashboard} />
      </PageHeader>
      <PageContent spacing={1}>
        <Typography variant={'h3'}>Referrals</Typography>
        <Stack>
          <SearchField
            onSearch={(value) => setSearchTerm(value)}
            endInputAdornment={
              <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
                <Typography variant="small" noWrap>
                  {total} {total === 1 ? 'Result' : 'Results'}
                </Typography>
                <DashboardFilters filter={filter} onChange={handleChangeFilter} onClear={handleClear} />
              </Stack>
            }
          />
          <DashboardTable
            page={page}
            perPage={perPage}
            onChangePage={setPage}
            onChangePerPage={setPerPage}
            total={total}
            referrals={data?.data ?? []}
          />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
