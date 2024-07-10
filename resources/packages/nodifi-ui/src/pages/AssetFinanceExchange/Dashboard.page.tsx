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
import { DashboardFiltersType } from '@/types';
import { isKeywordPresent } from '@/utils';
import { Dashboard } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { DashboardData } from './Dashboard.fixtures';

export const DashboardIndex = () => {
  const [searchTerm, setSearchTerm] = useState('');
  const [page, setPage] = useState(0);
  const [perPage, setPerPage] = useState(10);
  const [filter, setFilter] = useState<DashboardFiltersType>(DashboardDefaultFilter);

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

  const filteredResults = useMemo(() => {
    const keyword = searchTerm.toLocaleLowerCase().trim();
    return DashboardData.filter((data) => isKeywordPresent(keyword, data.name));
  }, [searchTerm]);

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
                  {filteredResults.length} {filteredResults.length === 1 ? 'Result' : 'Results'}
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
            results={filteredResults}
          />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
