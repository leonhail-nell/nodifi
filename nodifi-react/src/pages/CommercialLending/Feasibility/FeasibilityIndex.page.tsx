import {
  FeasibilityIndexFilter,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  SearchField,
} from '@/components';
import { Modal } from '@/constants';
import { useGetCalculators, useModal } from '@/hooks';
import { CalculatorsEnumsCalculatorType, TypeOfCalculatorsEnumsCalculatorType } from '@/types/enums';
import { Add, FilterList } from '@mui/icons-material';
import { Box, Button, Stack, Table, TableBody, TableCell, TableHead, TableRow, Typography } from '@mui/material';
import { format } from 'date-fns';
import { MouseEvent, ReactElement, useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export type FeasibilityFilters = {
  tool?: TypeOfCalculatorsEnumsCalculatorType;
  createdAt?: string;
};

export const FeasibilityIndex = (): ReactElement => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { data: calculators } = useGetCalculators(application);

  const [anchorEl, setAnchorEl] = useState<HTMLElement>();
  const [searchTerm, setSearchTerm] = useState('');
  const [filters, setFilters] = useState<FeasibilityFilters>({
    tool: undefined,
    createdAt: undefined,
  });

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

  const handleChange = useCallback((text: string) => {
    setSearchTerm(text);
  }, []);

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

  const filtered = useMemo(() => {
    const keyword = searchTerm.toLocaleLowerCase().trim();
    return calculators?.data?.filter((calculator: App.Calculators.CalculatorData) => calculator.type === keyword);
  }, [calculators, searchTerm]);

  const filterCount = useMemo(() => {
    return Object.values(filters).length;
  }, [filters]);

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

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Feasibility'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <SearchField
          onSearch={handleChange}
          endInputAdornment={
            <Stack direction="row" spacing={2} alignItems={'center'} justifyContent="space-between">
              <Box>
                <Typography variant="small" sx={(theme) => ({ color: theme.palette.grey[500] })} noWrap>
                  {filtered?.length}
                  {filtered?.length === 1 ? ' Result' : ' Results'}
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
              <TableCell>Tool</TableCell>
              <TableCell>Description</TableCell>
              <TableCell>Date Created</TableCell>
              <TableCell></TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {calculators?.data && calculators?.data?.length > 0 ? (
              calculators?.data?.map((calculator, index) => (
                <TableRow
                  key={`tool-${index}`}
                  onClick={() => navigate(`tools/${CalculatorTypeSlug[calculator.type]}/${calculator.id}/edit`)}
                >
                  <TableCell>
                    <Typography>{calculator.type}</Typography>
                  </TableCell>
                  <TableCell>
                    <Typography>{calculator.input?.description}</Typography>
                  </TableCell>
                  <TableCell>{format(calculator.createdAt, 'dd/MM/yyyy')}</TableCell>
                  <TableCell></TableCell>
                </TableRow>
              ))
            ) : (
              <TableRow>
                <TableCell colSpan={4}>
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
    </PageContainer>
  );
};
