import { ActionsMenu } from '@/components/common';
import { CalculatorsEnumsCalculatorType, TypeOfCalculatorsEnumsCalculatorType } from '@/types/enums';
import { DeleteOutlined, EditOutlined } from '@mui/icons-material';
import { TableCell, TableRow, Typography } from '@mui/material';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router-dom';

export const CalculatorRow = ({
  calculator,
  onClickDelete,
}: {
  calculator: App.Calculators.Data.CalculatorData;
  onClickDelete?: (calculator: string) => void;
}) => {
  const navigate = useNavigate();

  const CalculatorTypeSlug: {
    [key in Exclude<TypeOfCalculatorsEnumsCalculatorType, 'Amortisation Calculator'>]: string;
  } = useMemo(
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

  const calculatorType = useMemo(() => {
    if (calculator.type === CalculatorsEnumsCalculatorType.AmortisationCalculator) {
      throw new Error('Amortisation Calculator is not supported');
    }

    return CalculatorTypeSlug[calculator.type];
  }, [CalculatorTypeSlug, calculator.type]);

  const referenceActions = useCallback(
    (calculator: App.Calculators.Data.CalculatorData) => {
      return [
        {
          icon: EditOutlined,
          title: 'Edit',
          onClick: () => navigate(`./tools/${calculatorType}/${calculator.id}/edit`),
        },
        {
          icon: DeleteOutlined,
          title: 'Archive',
          onClick: () => onClickDelete?.(calculator.id),
        },
      ];
    },
    [calculatorType, navigate, onClickDelete]
  );

  return (
    <TableRow onClick={() => navigate(`./tools/${calculatorType}/${calculator.id}/edit`)}>
      <TableCell>
        <Typography>{calculator.type}</Typography>
      </TableCell>
      <TableCell>
        <Typography>{calculator.description}</Typography>
      </TableCell>
      <TableCell>{format(calculator.createdAt, 'dd/MM/yyyy')}</TableCell>
      <TableCell size={'small'}>
        <ActionsMenu actions={referenceActions(calculator)} />
      </TableCell>
    </TableRow>
  );
};
