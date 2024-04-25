import { CalculatorsEnumsCalculatorType, TypeOfCalculatorsEnumsCalculatorType } from '@/types/enums';
import { TableCell, TableRow, Typography } from '@mui/material';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';

export const CalculatorRow = ({ index, calculator }: { index: number; calculator: App.Calculators.CalculatorData }) => {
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

  return (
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
  );
};
