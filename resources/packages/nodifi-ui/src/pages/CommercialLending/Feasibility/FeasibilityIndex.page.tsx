import {
  DeleteDialog,
  FeasibilityIndexFilter,
  FeasibilityRow,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  SearchField,
} from '@/components';
import { Modal } from '@/constants';
import { useDeleteCalculator, useModal, usePaginatedBusinessesCalculator, usePaginatedPeopleCalculator } from '@/hooks';
import { useNotifications } from '@/providers';
import { TypeOfCalculatorsEnumsCalculatorType } from '@/types/enums';
import { Add, FilterList } from '@mui/icons-material';
import {
  Box,
  Button,
  Stack,
  Tab,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TablePagination,
  TableRow,
  Tabs,
  Typography,
} from '@mui/material';
import { MouseEvent, ReactElement, useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export type FeasibilityFilters = {
  tool?: TypeOfCalculatorsEnumsCalculatorType;
  createdAt?: string;
};

const FeasibilityTabs = {
  businesses: 'businesses',
  people: 'people',
};

export const FeasibilityIndex = (): ReactElement => {
  const { application } = useParams();
  const [businessPage, setBusinessPage] = useState(1);
  const [businessRowsPerPage, setBusinessRowsPerPage] = useState(25);
  const {
    data: businesses,
    total: totalBusiness,
    perPage: businessPerPage,
    hasNextPage: businessHasNextPage,
    hasPreviousPage: businessHasPreviousPage,
  } = usePaginatedBusinessesCalculator(businessPage, businessRowsPerPage, application, { useErrorBoundary: true });

  const [peoplePage, setPeoplePage] = useState(1);
  const [peopleRowsPerPage, setPeopleRowsPerPage] = useState(25);
  const {
    data: people,
    total: totalPeople,
    perPage: peoplePerPage,
    hasNextPage: peopleHasNextPage,
    hasPreviousPage: peopleHasPreviousPage,
  } = usePaginatedPeopleCalculator(peoplePage, peopleRowsPerPage, application, { useErrorBoundary: true });

  const navigate = useNavigate();

  const [tabValue, setTabValue] = useState(FeasibilityTabs.businesses);
  const [anchorEl, setAnchorEl] = useState<HTMLElement>();
  const [searchTerm, setSearchTerm] = useState('');
  const [filters, setFilters] = useState<FeasibilityFilters>({
    tool: undefined,
    createdAt: undefined,
  });
  const { mutate: deleteCalculator } = useDeleteCalculator();
  const notification = useNotifications();

  const [open] = useModal(Modal.FeasibilityToolFilterModal);
  const [deleteDialogOpen, setDeleteDialogOpen] = useState(false);
  const [feasibilityId, setFeasibilityId] = useState('');

  const isPeoplePageTab = useMemo(() => tabValue === FeasibilityTabs.people, [tabValue]);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Tool',
        icon: Add,
        onClick: () => navigate('./tools'),
      },
    ];
  }, [navigate]);

  const handleChange = useCallback(
    (text: string) => {
      setSearchTerm(text);
    },
    [setSearchTerm]
  );

  const handleShowFilter = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      setAnchorEl(e.currentTarget);
      open();
    },
    [open]
  );

  const handleChangeFilter = useCallback((data: FeasibilityFilters) => {
    setFilters(data);
  }, []);

  const handleChangeTab = useCallback((_: React.SyntheticEvent, value: string) => {
    setTabValue(value);
  }, []);

  const filterCount = useMemo(() => {
    return Object.values(filters).filter((value) => !!value).length;
  }, [filters]);

  const filteredBySearchTerm = useMemo(
    () =>
      isPeoplePageTab
        ? people?.data?.filter((item: App.ApplicationForms.Feasibility.Data.PersonCalculatorData) =>
            item.person.name.toLowerCase().trim().includes(searchTerm.toLowerCase().trim())
          )
        : businesses?.data?.filter((item: App.ApplicationForms.Feasibility.Data.BusinessCalculatorData) =>
            item.business.name.toLowerCase().trim().includes(searchTerm.toLowerCase().trim())
          ),
    [businesses, people, searchTerm, isPeoplePageTab]
  );

  const filteredByTool = useMemo(
    () =>
      filteredBySearchTerm
        ?.map((entity) => ({
          ...entity,
          calculators: filters.tool ? entity.calculators.filter((c) => c.type === filters.tool) : entity.calculators,
        }))
        .filter((entity) => entity.calculators.length),
    [filteredBySearchTerm, filters.tool]
  );

  const resultsCount = useMemo(
    () =>
      filteredByTool?.reduce((acc, curr) => {
        return acc + curr.calculators.length;
      }, 0),
    [filteredByTool]
  );

  const disabledNextButton = useMemo(
    () => (isPeoplePageTab ? !peopleHasNextPage : !businessHasNextPage),
    [isPeoplePageTab, peopleHasNextPage, businessHasNextPage]
  );
  const disabledPreviousButton = useMemo(
    () => (isPeoplePageTab ? !peopleHasPreviousPage : !businessHasPreviousPage),
    [isPeoplePageTab, peopleHasPreviousPage, businessHasPreviousPage]
  );
  const totalPageCount = useMemo(
    () => (isPeoplePageTab ? totalPeople : totalBusiness),
    [isPeoplePageTab, totalPeople, totalBusiness]
  );
  const page = useMemo(
    () => (isPeoplePageTab ? peoplePage - 1 : businessPage - 1),
    [isPeoplePageTab, peoplePage, businessPage]
  );
  const rowsPerPage = useMemo(
    () => (isPeoplePageTab ? peoplePerPage : businessPerPage),
    [isPeoplePageTab, peoplePerPage, businessPerPage]
  );

  const handleClickDelete = useCallback((calculator: string) => {
    setDeleteDialogOpen(true);
    setFeasibilityId(calculator);
  }, []);

  const handleDelete = useCallback(() => {
    deleteCalculator(
      { application, calculator: feasibilityId },
      {
        onError: () => {
          notification.addNotification({
            title: 'Failed to delete feasibility',
            severity: 'error',
          });
        },
        onSettled: () => {
          setFeasibilityId('');
          setDeleteDialogOpen(false);
        },
      }
    );
  }, [application, deleteCalculator, feasibilityId, notification]);

  const handlePageChange = useCallback(
    (page: number) => {
      if (isPeoplePageTab) {
        setPeoplePage(page + 1);
      } else {
        setBusinessPage(page + 1);
      }
    },
    [setPeoplePage, setBusinessPage, isPeoplePageTab]
  );

  const handleRowsPerPageChange = useCallback(
    (value: number) => {
      if (isPeoplePageTab) {
        setPeopleRowsPerPage(Number(value));
      } else {
        setBusinessRowsPerPage(Number(value));
      }
    },
    [isPeoplePageTab, setPeopleRowsPerPage, setBusinessRowsPerPage]
  );

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Feasibility'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <Tabs onChange={handleChangeTab} value={tabValue} sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <Tab value={FeasibilityTabs.businesses} label={'Businesses'} />
          <Tab value={FeasibilityTabs.people} label={'People'} />
        </Tabs>

        <SearchField
          onSearch={handleChange}
          endInputAdornment={
            <Stack direction="row" spacing={2} alignItems={'center'} justifyContent="space-between">
              <Box>
                <Typography variant="small" sx={(theme) => ({ color: theme.palette.grey[500] })} noWrap>
                  {resultsCount ?? '0'}
                  {resultsCount === 1 ? ' Result' : ' Results'}
                </Typography>
              </Box>
              <Button variant="text" color="inherit" onClick={handleShowFilter}>
                <Stack direction="row" spacing={1} alignItems="center">
                  <FilterList fontSize="small" />
                  <Typography>
                    {filterCount} {filterCount === 1 ? ' Active Filter' : ' Active Filters'}
                  </Typography>
                </Stack>
              </Button>
            </Stack>
          }
        />
        <TableContainer>
          <Table>
            <TableHead>
              <TableRow>
                <TableCell width={250}>Tool</TableCell>
                <TableCell>Description</TableCell>
                <TableCell width={200}>Date Created</TableCell>
                <TableCell width={50}></TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {filteredByTool?.length ? (
                filteredByTool.map((entity, index) => (
                  <FeasibilityRow key={index} entity={entity} onClickDelete={handleClickDelete} />
                ))
              ) : (
                <TableRow>
                  <TableCell colSpan={12}>
                    <Typography align={'center'}>No tools found.</Typography>
                  </TableCell>
                </TableRow>
              )}
            </TableBody>
          </Table>
          <TablePagination
            count={totalPageCount}
            page={page}
            component={'div'}
            onPageChange={(_, page: number) => handlePageChange(page)}
            onRowsPerPageChange={(event) => handleRowsPerPageChange(Number(event.target.value))}
            rowsPerPage={rowsPerPage}
            showFirstButton
            showLastButton
            slotProps={{
              actions: {
                nextButton: {
                  disabled: disabledNextButton,
                },
                previousButton: {
                  disabled: disabledPreviousButton,
                },
              },
            }}
          />
        </TableContainer>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../scenarios'),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../discovery'),
        }}
      />

      <FeasibilityIndexFilter onChange={handleChangeFilter} anchorEl={anchorEl} filters={filters} />

      <DeleteDialog
        onDelete={handleDelete}
        onClose={() => setDeleteDialogOpen(false)}
        onCancel={() => setDeleteDialogOpen(false)}
        open={deleteDialogOpen}
        title={'Archive Feasibility?'}
        description={`Are you sure you want to archive this feasibility?`}
      />
    </PageContainer>
  );
};
