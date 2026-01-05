import Add from '@mui/icons-material/Add';
import ArrowDownward from '@mui/icons-material/ArrowDownward';
import ArrowUpward from '@mui/icons-material/ArrowUpward';
import Sync from '@mui/icons-material/Sync';
import {
  Button,
  Chip,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableHeadProps,
  TablePagination,
  TableRow,
  Typography,
  styled,
} from '@mui/material';
import { MouseEvent, useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router';
import { LoadingStatus, SortOrder, TypeOfSortOrder } from '../../constants';
import { SimpleKYCQuery, useSimpleKYC } from '../../hooks';
import { useSimpleKYCContext } from '../../providers/SimpleKYCProvider';
import { SimpleKYCData, SimpleKYCResponseMeta } from '../../types';
import { Motion } from '../common/Motion';
import { PageContainer } from '../common/Page/PageContainer.component';
import { PageHeader } from '../common/Page/PageHeader.component';
import { PageTitle } from '../common/Page/PageTitle.component';
import { ActionButtons, PageTitleActionButtons } from '../common/Page/PageTitleActionButtons.component';
import { SearchField } from '../Forms/SearchField.component';
import { SimpleKYCMenu } from './SimpleKYCMenu.component';

const StyledTableHead = styled(TableHead)<TableHeadProps>(({ theme }) => ({
  '& th': {
    color: 'rgba(96, 96, 96)',
    backgroundColor: theme.palette.grey[100],
  },
  height: 40,
}));

function formatDate(d: string) {
  const date = new Date(d);
  return date.toLocaleDateString('en-GB');
}

export const SimpleKYCReports = () => {
  const { setGroupsDialog, setSelectedEntity } = useSimpleKYCContext();

  const [entities, setEntities] = useState<SimpleKYCData[]>([]);

  const [searchTerm, setSearchTerm] = useState('');
  const [tableMeta, setTableMeta] = useState<SimpleKYCResponseMeta>();
  const [order, setOrder] = useState<TypeOfSortOrder | undefined>(undefined);
  const navigate = useNavigate();
  const [simpleKYCQuery, setSimpleKYCQuery] = useState<SimpleKYCQuery>({ 'filter[per_page]': 20 });
  const [page, setPage] = useState(0);

  const { data: kycData, refetch: refetchKYCData, status: kycStatus } = useSimpleKYC(simpleKYCQuery);

  useEffect(() => {
    if (kycStatus === LoadingStatus.Success) {
      setEntities(kycData?.data.reverse() ?? []);
      setTableMeta(kycData?.meta);
    }
  }, [kycData, kycStatus, setEntities]);

  useEffect(() => {
    refetchKYCData();
  }, [simpleKYCQuery, refetchKYCData]);

  const handleChange = useCallback(
    (text: string) => {
      setSearchTerm(text);
    },
    [setSearchTerm]
  );

  const filteredEntities = useCallback(
    (filter: string) => {
      const keyword = filter.toLocaleLowerCase().trim();
      return entities
        .reduce((acc: SimpleKYCData[], current: SimpleKYCData) => {
          const insertIndex = acc.findIndex((entity: SimpleKYCData) => {
            if (order) {
              return order === SortOrder.asc
                ? entity['entity'].localeCompare(current['entity']) > 0
                : entity['entity'].localeCompare(current['entity']) < 0;
            }
            return -1;
          });

          if (insertIndex === -1) {
            acc.push(current);
          } else {
            acc.splice(insertIndex, 0, current);
          }

          return acc;
        }, [])
        .filter((entity: SimpleKYCData) => {
          if (keyword.length === 0) return true;
          return entity.entity.toLocaleLowerCase().includes(keyword);
        });
    },
    [entities, order]
  );

  const handleChangePage = (_event: MouseEvent<HTMLButtonElement> | null, newPage: number) => {
    if (tableMeta) {
      if (newPage > page) {
        setSimpleKYCQuery({ cursor: tableMeta.next_cursor ?? '' });
      } else {
        setSimpleKYCQuery({ cursor: tableMeta.prev_cursor ?? '' });
      }
      setPage(newPage);
    }
  };

  const openGroupsModal = useCallback(
    (data: SimpleKYCData) => {
      setSelectedEntity(data);
      setGroupsDialog(true);
    },
    [setGroupsDialog, setSelectedEntity]
  );

  const getCount = useMemo(() => {
    if (tableMeta && !tableMeta.next_cursor) {
      return page * 20 + entities.length;
    }
    return -1;
  }, [tableMeta, page, entities]);

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'Report',
        onClick: () => {
          navigate(`/simplekyc/new`);
        },
        startIcon: Add,
        variant: 'contained',
      },
    ];
  }, [navigate]);

  const toggleOrder = useCallback(() => {
    const newOrder = order === SortOrder.asc ? SortOrder.desc : SortOrder.asc;
    setOrder(newOrder);
  }, [order]);

  const TableHeader = useMemo(
    () => (
      <StyledTableHead>
        <TableRow>
          <TableCell size="small">
            <Typography fontWeight="600">Entity</Typography>
          </TableCell>
          <TableCell size="small" width={120}>
            <Typography fontWeight="600">Created</Typography>
          </TableCell>
          <TableCell size="small" width={200}>
            <Typography fontWeight="600">Reference</Typography>
          </TableCell>
          <TableCell size="small"></TableCell>
        </TableRow>
      </StyledTableHead>
    ),
    []
  );

  if (!entities.length) {
    return (
      <PageContainer>
        <PageHeader>
          <PageTitle title="Simple KYC" endAdornment={<PageTitleActionButtons actions={pageActions} />} />
        </PageHeader>

        <Stack spacing={2}>
          <TableContainer sx={{ width: '100%', margin: 'auto', maxHeight: 'calc(100vh - 290px)' }}>
            <Table stickyHeader>
              {TableHeader}
              <TableBody>
                <TableRow>
                  <TableCell colSpan={4}>
                    <Typography variant="body1">No reports found.</Typography>
                  </TableCell>
                </TableRow>
              </TableBody>
            </Table>
          </TableContainer>
        </Stack>
      </PageContainer>
    );
  }

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="Simple KYC" endAdornment={<PageTitleActionButtons actions={pageActions} />} />
      </PageHeader>

      <Stack direction="column" spacing={1}>
        <SearchField
          onSearch={handleChange}
          endInputAdornment={
            <Stack direction="row" spacing={2} alignItems="center" justifyContent="space-between">
              <Typography variant="small" sx={(theme) => ({ color: theme.palette.grey[500] })} noWrap>
                {filteredEntities(searchTerm).length}
                {filteredEntities(searchTerm).length === 1 ? ' Result' : ' Results'}
              </Typography>
              <Button
                onClick={toggleOrder}
                size="small"
                variant="text"
                startIcon={order === SortOrder.asc ? <ArrowDownward /> : <ArrowUpward />}
              >
                Entity
              </Button>
            </Stack>
          }
        />

        <Stack spacing={2}>
          <TableContainer sx={{ width: '100%', margin: 'auto', maxHeight: 'calc(100vh - 290px)' }}>
            <Table stickyHeader>
              {TableHeader}
              <TableBody>
                {filteredEntities(searchTerm).map((entity) => (
                  <TableRow key={entity.id}>
                    <TableCell size="small">
                      <Stack direction="row" spacing={2} alignItems={'center'}>
                        <Typography variant="body1">{entity.entity}</Typography>
                        {!entity.status.final && (
                          <Chip
                            variant="light"
                            icon={
                              <Motion type="spin" animate={true}>
                                <Sync color="primary" sx={{ display: 'block' }} />
                              </Motion>
                            }
                            size="small"
                            label="Running"
                          />
                        )}
                      </Stack>
                    </TableCell>
                    <TableCell size="small">
                      <Typography variant="body1">{formatDate(entity.created_at)}</Typography>
                    </TableCell>
                    <TableCell size="small">
                      <Typography variant="body1">{entity.external_reference}</Typography>
                    </TableCell>
                    <TableCell size="small" align="right" onClick={(e: MouseEvent) => e.stopPropagation()}>
                      <SimpleKYCMenu data={entity} onGenerate={openGroupsModal} />
                    </TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </TableContainer>
          <TablePagination
            count={getCount}
            page={page}
            component="div"
            onPageChange={handleChangePage}
            rowsPerPage={20}
            rowsPerPageOptions={[]}
            slotProps={{
              actions: {
                nextButton: {
                  disabled: !tableMeta?.next_cursor,
                },
                previousButton: {
                  disabled: !tableMeta?.prev_cursor,
                },
              },
            }}
          />
        </Stack>
      </Stack>
    </PageContainer>
  );
};
