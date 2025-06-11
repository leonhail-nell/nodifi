import Add from '@mui/icons-material/Add';
import CalculateOutlined from '@mui/icons-material/CalculateOutlined';
import Delete from '@mui/icons-material/Delete';
import Edit from '@mui/icons-material/Edit';
import Rule from '@mui/icons-material/Rule';
import {
  Button,
  CircularProgress,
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
import { t } from '@nodifi/i18n';
import { EnumsCrm, EnumsQuoteSourceType } from '@nodifi/types';
import { memo, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  ActionsMenu,
  DeleteDialog,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SearchField,
  StyledTableRow,
} from '../../components';
import { Modal, MuiColours, PageOptionsDefault, PageRowDefault } from '../../constants';
import { useCurrentUser, useDeleteLoanCalculator, useDeleteQuote, useGetQuotes, useModal } from '../../hooks';
import { useNotifications } from '../../providers';

interface PaginationState {
  page: number;
  rowsPerPage: number;
}

export const QuotesIndex = () => {
  const navigate = useNavigate();
  const { mutate: deleteCalculator, isLoading: deleteCalculatorLoading } = useDeleteLoanCalculator();
  const { mutate: deleteQuote, isLoading: deleteQuoteIsLoading } = useDeleteQuote();
  const { addNotification } = useNotifications();

  const [nameSearch, setNameSearch] = useState('');
  const [filter, setFilter] = useState('');
  const [pagination, setPagination] = useState<PaginationState>({
    page: 0,
    rowsPerPage: PageRowDefault,
  });
  const [setOpen, setClose, isOpen] = useModal(Modal.QuoteDeleteDialog);
  const [selectedQuoteId, setSelectedQuoteId] = useState<string | undefined>();
  const { data: currentUser } = useCurrentUser();

  const { data, isLoading, isSuccess, isError } = useGetQuotes({
    filter,
    page: pagination.page,
    rowsPerPage: pagination.rowsPerPage,
  });

  const handleClickDelete = useCallback(
    (id: string) => {
      setSelectedQuoteId(id);
      setOpen();
    },
    [setSelectedQuoteId, setOpen]
  );

  const handleDelete = useCallback(() => {
    const filteredQuotes = data?.data.find((quote) => quote.id === selectedQuoteId);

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
  }, [deleteCalculator, setSelectedQuoteId, setClose, selectedQuoteId, addNotification, data, deleteQuote]);

  const handleClickQuote = useCallback(
    (row: App.Quotes.Data.StandaloneQuoteIndexData) => {
      if (row.source === EnumsQuoteSourceType.LoanCalculator) {
        return navigate(`../quotes/loan-calculators/${row.id}`);
      }

      return navigate(`../quotes/${row.id}`);
    },
    [navigate]
  );

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Quote',
        icon: Add,
        onClick: () => navigate('/quotes/add-quote'),
      },
    ];
  }, [navigate]);

  const QuoteRow = memo(({ row }: { row: App.Quotes.Data.StandaloneQuoteIndexData }) => {
    const { id, name, productType, loanAmount, balloon, term, createdAt, source } = row;

    const quoteActions = useMemo(() => {
      return [
        {
          icon: Edit,
          title: 'Edit',
          onClick: () => handleClickQuote(row),
        },
        {
          icon: Delete,
          title: 'Delete',
          color: MuiColours.Error,
          onClick: () => handleClickDelete(id),
        },
      ];
    }, [row, id]);

    return (
      <StyledTableRow key={id} noHover onClick={() => handleClickQuote(row)}>
        <TableCell width={300} sx={{ textWrap: 'nowrap' }}>
          <Stack direction={'row'} spacing={1} alignItems={'center'}>
            {source === EnumsQuoteSourceType.LoanCalculator ? <CalculateOutlined /> : <Rule />}
            {name}
          </Stack>
        </TableCell>
        <TableCell width={200} sx={{ textWrap: 'nowrap' }}>
          {productType ? t(productType, { ns: 'applicationProductTypes' }) : '-'}
        </TableCell>
        <TableCell align={'right'}>{loanAmount.currency}</TableCell>
        <TableCell align={'right'}>{balloon.currency}</TableCell>
        <TableCell width={120} sx={{ textWrap: 'nowrap' }}>
          {term}
        </TableCell>
        <TableCell>{createdAt}</TableCell>
        <TableCell width={60}>
          <ActionsMenu actions={quoteActions} />
        </TableCell>
      </StyledTableRow>
    );
  });

  const searchAdornment = () => (
    <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
      <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
        <Typography variant="small" noWrap>
          {data?.meta?.total} {data?.meta?.total === 1 ? 'Result' : 'Results'}
        </Typography>
      </Stack>
      <Button
        data-testid={'search-abn-button'}
        variant={'light'}
        onClick={() => setFilter(nameSearch)}
        loading={isLoading}
      >
        Search
      </Button>
    </Stack>
  );

  return (
    <PageContainer disableGutters={false} size={'lg'}>
      <PageHeader>
        <NavigationBack
          label="Tools"
          buttonProps={{ onClick: () => navigate('/tools') }}
          hide={currentUser?.user?.defaultGroup?.crm !== EnumsCrm.MyCRM}
        />

        <PageTitle title="Quotes" actions={pageActions} />
      </PageHeader>

      <PageContent isLoading={isLoading} spacing={1}>
        <SearchField
          onSearch={(text) => setNameSearch(text)}
          onKeyDown={(e) => e.key === 'Enter' && setFilter(nameSearch)}
          endInputAdornment={searchAdornment()}
        />
        <TableContainer>
          <Table data-testid="quotes-table" stickyHeader>
            <TableHead sx={(theme) => ({ backgroundColor: theme.palette.grey[100] })}>
              <TableRow>
                <TableCell>Name</TableCell>
                <TableCell>Product Type</TableCell>
                <TableCell align={'right'}>Loan Amount</TableCell>
                <TableCell align={'right'}>Balloon</TableCell>
                <TableCell>Term</TableCell>
                <TableCell>Date Created</TableCell>
                <TableCell></TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {isLoading && (
                <StyledTableRow noCursor noHover>
                  <TableCell colSpan={7}>
                    <Stack flexDirection={'row'} justifyContent={'center'}>
                      <CircularProgress />
                    </Stack>
                  </TableCell>
                </StyledTableRow>
              )}
              {isSuccess && data?.data.length > 0 && data?.data.map((item) => <QuoteRow key={item.id} row={item} />)}
              {!isLoading && data?.data.length === 0 && (
                <StyledTableRow noHover noCursor>
                  <TableCell colSpan={7} sx={{ textAlign: 'center' }}>
                    No Results Found
                  </TableCell>
                </StyledTableRow>
              )}
              {!isLoading && isError && (
                <StyledTableRow noHover noCursor>
                  <TableCell colSpan={7} sx={{ textAlign: 'center' }}>
                    Error fetching quotes. Please try again.
                  </TableCell>
                </StyledTableRow>
              )}
            </TableBody>
          </Table>
        </TableContainer>
        <TablePagination
          rowsPerPageOptions={PageOptionsDefault}
          component="div"
          count={data?.meta?.total ?? 0}
          rowsPerPage={pagination.rowsPerPage}
          page={pagination.page}
          onPageChange={(_, page) => setPagination((prev) => ({ ...prev, page }))}
          onRowsPerPageChange={(e) => setPagination((prev) => ({ ...prev, rowsPerPage: Number(e.target.value) }))}
        />
      </PageContent>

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
    </PageContainer>
  );
};
