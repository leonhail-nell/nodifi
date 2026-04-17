import CalculateOutlined from '@mui/icons-material/CalculateOutlined';
import Delete from '@mui/icons-material/Delete';
import Edit from '@mui/icons-material/Edit';
import RuleOutlined from '@mui/icons-material/RuleOutlined';
import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsApplicationsProductType, EnumsQuoteSourceType } from '@nodifi/types';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useInView } from 'react-intersection-observer';
import { useNavigate } from 'react-router';
import { createActionsDisplayColumn, NodifiTable, NodifiTableSearch } from '..';
import { Modal } from '../../constants';
import { useDebounce, useDeleteLoanCalculator, useDeleteQuote, useGetQuotesInfinite, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { DeleteDialog } from '../common/DeleteDialog.component';

export const QuotesContent = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: deleteCalculator, isPending: deleteCalculatorLoading } = useDeleteLoanCalculator();
  const { mutate: deleteQuote, isPending: deleteQuoteIsLoading } = useDeleteQuote();
  const [selectedQuoteId, setSelectedQuoteId] = useState<string | undefined>();
  const [nameSearch, setNameSearch] = useState('');
  const [setOpen, setClose, isOpen] = useModal(Modal.QuoteDeleteDialog);
  const { ref: inViewRef, inView } = useInView();

  const debouncedFilter = useDebounce(nameSearch, 400);

  const { data, fetchNextPage, hasNextPage, isFetchingNextPage, isFetching, isError } = useGetQuotesInfinite({
    filter: debouncedFilter,
    rowsPerPage: 50,
  });

  const flattenedData = useMemo(() => {
    return data?.pages.flatMap((page) => page.data) ?? [];
  }, [data?.pages]);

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
            {context.row.original.source === EnumsQuoteSourceType.LoanCalculator ? (
              <CalculateOutlined fontSize="small" />
            ) : (
              <RuleOutlined fontSize="small" />
            )}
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
        cell: (context) =>
          context.row.original.productType === EnumsApplicationsProductType.InvestmentCommercialProperty
            ? '-'
            : context.getValue(),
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

  const handleSearch = useCallback(
    (term?: string) => {
      if (term !== undefined) {
        setNameSearch(term);
      }
    },
    [setNameSearch]
  );

  useEffect(() => {
    if (inView && hasNextPage && !isFetchingNextPage) {
      fetchNextPage();
    }
  }, [inView, hasNextPage, isFetchingNextPage, fetchNextPage]);

  return (
    <>
      <NodifiTableSearch enableViews={false} searchTerm={nameSearch} onChange={setNameSearch} onSearch={handleSearch} />

      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'quotes-table',
          },
        }}
        onScrollEnd={inViewRef}
        data={flattenedData}
        columns={columns}
        isLoading={isFetching}
        isFetchingNextPage={isFetchingNextPage}
        scrollResetKey={nameSearch}
        isError={isError}
        rowConfig={{ onClickRow: (row) => handleClickQuote(row) }}
      />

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
    </>
  );
};
