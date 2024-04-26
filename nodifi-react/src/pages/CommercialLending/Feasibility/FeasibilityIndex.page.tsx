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
import { useDeleteCalculator, useFeasibility, useModal } from '@/hooks';
import { useNotifications } from '@/providers';
import { CalculatorsEnumsCalculatorType, TypeOfCalculatorsEnumsCalculatorType } from '@/types/enums';
import { Add, FilterList } from '@mui/icons-material';
import {
  Box,
  Button,
  Stack,
  Tab,
  Table,
  TableBody,
  TableCell,
  TableHead,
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
  const navigate = useNavigate();
  const { data: feasibility } = useFeasibility(application);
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

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Tool',
        icon: Add,
        onClick: () => navigate('tools'),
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
      tabValue === FeasibilityTabs.people
        ? feasibility?.people?.filter((item: App.ApplicationForms.Feasibility.Data.PersonCalculatorData) =>
            item.person.name.toLowerCase().trim().includes(searchTerm.toLowerCase().trim())
          )
        : feasibility?.businesses.filter((item: App.ApplicationForms.Feasibility.Data.BusinessCalculatorData) =>
            item.business.legalEntityName.toLowerCase().trim().includes(searchTerm.toLowerCase().trim())
          ),
    [feasibility?.businesses, feasibility?.people, searchTerm, tabValue]
  );

  const filteredByTool = useMemo(
    () =>
      filteredBySearchTerm
        ?.map((entity) => ({
          ...entity,
          calculators: filters.tool
            ? entity.calculators.filter(
                (c) => c.type === filters.tool && c.type !== CalculatorsEnumsCalculatorType.FinancialScorecard
              )
            : entity.calculators.filter((c) => c.type !== CalculatorsEnumsCalculatorType.FinancialScorecard),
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
        onSettled: () => setFeasibilityId(''),
      }
    );
  }, [application, deleteCalculator, feasibilityId, notification]);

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
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../scenarios', { relative: 'path' }),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../discovery', { relative: 'path' }),
        }}
      />

      <FeasibilityIndexFilter onChange={handleChangeFilter} anchorEl={anchorEl} filters={filters} />

      <DeleteDialog
        onDelete={() => handleDelete()}
        onClose={() => setDeleteDialogOpen(false)}
        onCancel={() => setDeleteDialogOpen(false)}
        open={deleteDialogOpen}
        title={'Delete Feasibility?'}
        description={`Are you sure you want to delete this feasibility from the application?`}
      />
    </PageContainer>
  );
};
