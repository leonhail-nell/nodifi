import { AbnLookupFilters, BaseDrawer, FilterType, SearchField } from '@/components';
import { AbnDefaultRowPage, DefaultAbnLookupFilter, Modal } from '@/constants';
import { useAbnNameSearch, useAbnSearch, useModal } from '@/hooks';
import { ParseNameSearchResultsInterface, abnEntityDetails, parseAbnNameSearchResults } from '@/utils';
import { LoadingButton } from '@mui/lab';
import { Stack, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { AbnLookupDrawerTable } from './AbnLookupDrawerTable.component';

export type AbnLookupDrawerProps = {
  onSelected: (selected: ReturnType<typeof abnEntityDetails>) => void;
};

export const AbnLookupDrawer = ({ onSelected }: AbnLookupDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.SearchAbnDrawer);
  const [search, setSearch] = useState('');
  const [querySearchTerm, setQuerySearchTerm] = useState('');
  const [ABNNumber, setAbnNumber] = useState<string>();
  const [page, setPage] = useState(0);
  const [rowsPerPage, setRowsPerPage] = useState(AbnDefaultRowPage);
  const [filters, setFilters] = useState<FilterType>(DefaultAbnLookupFilter);
  const { data: abnSearchDetails, isFetching: abnSearchDetailsIsFetching } = useAbnSearch(ABNNumber);
  const { data: paginatedResponse, isFetching: abnNameSearchDetailsIsFetching } = useAbnNameSearch(
    page,
    rowsPerPage,
    querySearchTerm,
    filters
  );

  const handleClose = useCallback(() => {
    close();
  }, [close]);

  const filteredNameResult = useMemo(
    (): ParseNameSearchResultsInterface[] | undefined => parseAbnNameSearchResults(paginatedResponse?.data),
    [paginatedResponse?.data]
  );

  return (
    <BaseDrawer
      open={isOpen}
      title={'Select ABN'}
      onClose={() => handleClose()}
      disableContentPadding
      secondaryAction={{
        text: 'Cancel',
        onClick: () => handleClose(),
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Use Selected',
        buttonProps: {
          loading: abnSearchDetailsIsFetching || abnNameSearchDetailsIsFetching,
        },
        onClick: () => onSelected(abnEntityDetails(abnSearchDetails?.[0])),
      }}
    >
      <Stack>
        <SearchField
          onSearch={(value) => setSearch(value)}
          onKeyDown={(e) => {
            if (e.key === 'Enter') {
              setQuerySearchTerm(search);
            }
          }}
          endInputAdornment={
            <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
              {filteredNameResult && (
                <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
                  <Typography variant="small" noWrap>
                    {paginatedResponse?.meta?.total ?? 0} {paginatedResponse?.meta?.total === 1 ? 'Result' : 'Results'}
                  </Typography>
                  <AbnLookupFilters
                    filters={filters}
                    onChange={(data) => {
                      setFilters(data);
                    }}
                  />
                </Stack>
              )}
              <LoadingButton
                variant={'light'}
                onClick={() => setQuerySearchTerm(search)}
                loading={abnNameSearchDetailsIsFetching}
              >
                Search
              </LoadingButton>
            </Stack>
          }
        />
        <AbnLookupDrawerTable
          isLoading={abnNameSearchDetailsIsFetching}
          nameResults={filteredNameResult ?? []}
          onSelect={(value) => setAbnNumber(value)}
          selected={ABNNumber}
          page={page}
          total={paginatedResponse?.meta?.total ?? 0}
          rowsPerPage={rowsPerPage}
          onPageChange={(page) => setPage(page)}
          onRowsPerPageChange={(rowsPerPage) => setRowsPerPage(rowsPerPage)}
        />
      </Stack>
    </BaseDrawer>
  );
};
