import {
  FeasibilityIndexFilter,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  SearchField,
  StyledTableRow,
} from '@/components';
import { Modal } from '@/constants';
import { useFeasibility, useModal } from '@/hooks';
import { CalculatorsEnumsCalculatorType, TypeOfCalculatorsEnumsCalculatorType } from '@/types/enums';
import { filterFeasibilityBusinesses, filterFeasibilityPeople } from '@/utils';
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
import { format } from 'date-fns';
import { Fragment, MouseEvent, ReactElement, useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export type FeasibilityFilters = {
  tool?: TypeOfCalculatorsEnumsCalculatorType;
  createdAt?: string;
};

const CalculatorRows = ({
  data,
  selectedType,
}: {
  data:
    | (
        | App.ApplicationForms.Feasibility.Data.BusinessCalculatorData
        | App.ApplicationForms.Feasibility.Data.PersonCalculatorData
      )[]
    | undefined;
  selectedType?: TypeOfCalculatorsEnumsCalculatorType;
}) => {
  const navigate = useNavigate();

  const CalculatorTypeSlug: Record<TypeOfCalculatorsEnumsCalculatorType, string> = useMemo(
    () => ({
      [CalculatorsEnumsCalculatorType.StatementOfPosition]: 'statement-of-position',
      [CalculatorsEnumsCalculatorType.BusinessActivityStatement]: 'business-activity-statement',
      [CalculatorsEnumsCalculatorType.BusinessPlan]: 'business-plan',
      [CalculatorsEnumsCalculatorType.FinancialScorecard]: 'financial-scorecard',
      [CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet]: 'property-development-funding-worksheet',
      [CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry]: 'weighted-average-lease-expiry',
      [CalculatorsEnumsCalculatorType.TenancySchedule]: 'tenancy-schedule',
    }),
    []
  );

  const checkFilter = (
    entity:
      | App.ApplicationForms.Feasibility.Data.BusinessCalculatorData
      | App.ApplicationForms.Feasibility.Data.PersonCalculatorData
  ) => !selectedType || entity.calculators.some((value: App.Calculators.CalculatorData) => value.type === selectedType);

  return data?.length && data.length > 0 && data.some((entity) => checkFilter(entity)) ? (
    data?.map((entity, index) =>
      checkFilter(entity) ? (
        <Fragment key={index}>
          <StyledTableRow>
            <TableCell colSpan={4}>
              <Typography variant={'body2'}>
                {'business' in entity ? entity.business.legalEntityName : entity.person.name}
              </Typography>
            </TableCell>
          </StyledTableRow>
          {entity.calculators.map((calculator, index) =>
            !selectedType || calculator.type === selectedType ? (
              <TableRow
                key={`tool-${index}`}
                onClick={() => navigate(`tools/${CalculatorTypeSlug[calculator.type]}/${calculator.id}/edit`)}
              >
                <TableCell>
                  <Typography>{calculator.type}</Typography>
                </TableCell>
                <TableCell>
                  <Typography>{calculator.description}</Typography>
                </TableCell>
                <TableCell>{format(calculator.createdAt, 'dd/MM/yyyy')}</TableCell>
                <TableCell size={'small'} width={50}></TableCell>
              </TableRow>
            ) : undefined
          )}
        </Fragment>
      ) : undefined
    )
  ) : (
    <TableRow>
      <TableCell colSpan={12}>
        <Typography align={'center'}>No tools found.</Typography>
      </TableCell>
    </TableRow>
  );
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

  const [tableData, setTableData] = useState<
    | (
        | App.ApplicationForms.Feasibility.Data.BusinessCalculatorData
        | App.ApplicationForms.Feasibility.Data.PersonCalculatorData
      )[]
    | undefined
  >();

  const [open] = useModal(Modal.FeasibilityToolFilterModal);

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

  const resultsCount = tableData?.reduce((acc, curr) => {
    return acc + curr.calculators.length;
  }, 0);

  useEffect(() => {
    if (tabValue === FeasibilityTabs.people) {
      setTableData(
        feasibility?.people?.filter((item: App.ApplicationForms.Feasibility.Data.PersonCalculatorData) =>
          filterFeasibilityPeople(item, searchTerm)
        ) ?? []
      );
      return;
    }

    setTableData(
      feasibility?.businesses.filter((item: App.ApplicationForms.Feasibility.Data.BusinessCalculatorData) =>
        filterFeasibilityBusinesses(item, searchTerm)
      ) ?? []
    );
  }, [feasibility?.businesses, feasibility?.people, tabValue, searchTerm]);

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
            <CalculatorRows data={tableData ?? []} selectedType={filters?.tool} />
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
    </PageContainer>
  );
};
