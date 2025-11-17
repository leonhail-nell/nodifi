import CalculateOutlined from '@mui/icons-material/CalculateOutlined';
import Delete from '@mui/icons-material/Delete';
import Edit from '@mui/icons-material/Edit';
import { Box, Button, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsQuoteSourceType } from '@nodifi/types';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useCallback, useMemo, useState } from 'react';
import { useOnInView } from 'react-intersection-observer';
import { useNavigate } from 'react-router-dom';
import { createActionsDisplayColumn, NodifiTable } from '..';
import { Modal, PageRowDefault } from '../../constants';
import { useDeleteLoanCalculator, useDeleteQuote, useGetQuotesInfinite, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { DeleteDialog } from '../common/DeleteDialog.component';
import { SearchField } from '../Forms/SearchField.component';

export const QuotesContent = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: deleteCalculator, isPending: deleteCalculatorLoading } = useDeleteLoanCalculator();
  const { mutate: deleteQuote, isPending: deleteQuoteIsLoading } = useDeleteQuote();
  const [selectedQuoteId, setSelectedQuoteId] = useState<string | undefined>();
  const [filter, setFilter] = useState('');
  const [nameSearch, setNameSearch] = useState('');
  const [setOpen, setClose, isOpen] = useModal(Modal.QuoteDeleteDialog);

  const { data, fetchNextPage, hasNextPage, isFetchingNextPage, isFetching, isError } = useGetQuotesInfinite({
    filter,
    rowsPerPage: PageRowDefault,
  });

  const fetchNextPageCallback = useCallback(() => {
    if (hasNextPage && !isFetchingNextPage) {
      fetchNextPage();
    }
  }, [fetchNextPage, hasNextPage, isFetchingNextPage]);

  const flattenedData = useMemo(() => {
    return data?.pages.flatMap((page) => page.data) ?? [];
  }, [data?.pages]);

  const inViewRef = useOnInView((inView) => {
    if (inView) {
      fetchNextPageCallback();
    }
  });

  const columnHelper = createColumnHelper<App.Quotes.Data.StandaloneQuoteIndexData>();

  const handleDelete = useCallback(() => {
    const filteredQuotes = flattenedData.find((quote) => quote.id === selectedQuoteId);

    if (filteredQuotes?.source === EnumsQuoteSourceType.LoanCalculator) {
      return deleteCalculator(selectedQuoteId, {
        onSuccess: () => {
          addNotification({
            title: 'Quote deleted successfully',
            severity: 'success',
          });
          setSelectedQuoteId(undefined);
          setClose();
        },
        onError: () =>
          addNotification({
            title: 'Failed to delete quote',
            severity: 'error',
          }),
      });
    }

    return deleteQuote(selectedQuoteId, {
      onSuccess: () => {
        addNotification({
          title: 'Quote deleted successfully',
          severity: 'success',
        });
        setSelectedQuoteId(undefined);
        setClose();
      },
      onError: () =>
        addNotification({
          title: 'Failed to delete quote',
          severity: 'error',
        }),
    });
  }, [addNotification, deleteCalculator, deleteQuote, flattenedData, selectedQuoteId, setClose]);

  const handleClickDelete = useCallback(
    (id: string) => {
      setSelectedQuoteId(id);
      setOpen();
    },
    [setSelectedQuoteId, setOpen]
  );

  const handleClickQuote = useCallback(
    (row: App.Quotes.Data.StandaloneQuoteIndexData) => {
      if (row.source === EnumsQuoteSourceType.LoanCalculator) {
        return navigate(`../quotes/loan-calculators/${row.id}`);
      }

      return navigate(`../quotes/${row.id}`);
    },
    [navigate]
  );

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Quotes.Data.StandaloneQuoteIndexData, any>[]>(
    () => [
      columnHelper.accessor('name', {
        header: 'Name',
        cell: (context) => (
          <Stack direction="row" spacing={1} alignItems="center">
            <CalculateOutlined fontSize="small" />
            <Typography noWrap>{context.getValue()}</Typography>
          </Stack>
        ),
        minSize: 200,
        maxSize: 400,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('productType', {
        header: 'Product Type',
        cell: (context) =>
          context.row.original.productType
            ? t(context.row.original.productType, { ns: 'applicationProductTypes' })
            : '-',
        minSize: 200,
        meta: {
          isGrow: true,
          textOverflow: true,
        },
      }),
      columnHelper.accessor('loanAmount.currency', {
        header: 'Loan Amount',
        size: 150,
        meta: {
          align: 'right',
        },
      }),
      columnHelper.accessor('balloon.currency', {
        header: 'Balloon',
        size: 150,
        meta: {
          align: 'right',
        },
      }),
      columnHelper.accessor('term', {
        header: 'Term',
        size: 125,
      }),
      columnHelper.accessor('createdAt', {
        header: 'Date Created',
        size: 125,
      }),
      createActionsDisplayColumn({
        getMenuItems: (row) => [
          {
            icon: Edit,
            title: 'Edit',
            onClick: () => handleClickQuote(row),
          },
          {
            icon: Delete,
            title: 'Delete',
            color: 'error',
            onClick: () => handleClickDelete(row.id),
          },
        ],
      }),
    ],
    [columnHelper, handleClickQuote, handleClickDelete]
  );

  const searchAdornment = () => (
    <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
      <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
        <Typography variant="small" noWrap>
          {data?.pages[0]?.meta?.total} {data?.pages[0]?.meta?.total === 1 ? 'Result' : 'Results'}
        </Typography>
      </Stack>

      <Button
        data-testid={'search-abn-button'}
        variant={'light'}
        onClick={() => setFilter(nameSearch)}
        loading={isFetching}
      >
        Search
      </Button>
    </Stack>
  );

  return (
    <Stack spacing={1}>
      <SearchField
        onSearch={(text) => setNameSearch(text)}
        onKeyDown={(e) => e.key === 'Enter' && setFilter(nameSearch)}
        endInputAdornment={searchAdornment()}
      />

      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'quotes-table',
          },
        }}
        data={flattenedData}
        columns={columns}
        isLoading={isFetching}
        isFetchingNextPage={isFetchingNextPage}
        isError={isError}
        rowConfig={{ onClickRow: (row) => handleClickQuote(row) }}
      />

      <Box ref={inViewRef} />

      <DeleteDialog
        title={'Confirmation'}
        onCancel={setClose}
        isLoading={deleteCalculatorLoading || deleteQuoteIsLoading}
        onClose={setClose}
        onDelete={handleDelete}
        open={isOpen}
      >
        <Stack spacing={4}>
          <Typography>Are you sure you want to delete the quote?</Typography>
        </Stack>
      </DeleteDialog>
    </Stack>
  );
};
