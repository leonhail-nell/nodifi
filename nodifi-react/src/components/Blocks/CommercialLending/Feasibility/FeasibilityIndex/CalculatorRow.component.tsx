import { ActionsMenu } from '@/components/common';
import { CalculatorsEnumsCalculatorType, TypeOfCalculatorsEnumsCalculatorType } from '@/types/enums';
import { EditOutlined } from '@mui/icons-material';
import { TableCell, TableRow, Typography } from '@mui/material';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router-dom';

export const CalculatorRow = ({
  calculator,
  onClickDelete,
}: {
  calculator: App.Calculators.CalculatorData;
  onClickDelete?: (calculator: string) => void;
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

  const referenceActions = useCallback(
    (calculator: App.Calculators.CalculatorData) => {
      return [
        {
          icon: EditOutlined,
          title: 'Edit',
          onClick: () => navigate(`../tools/${CalculatorTypeSlug[calculator.type]}/${calculator.id}/edit`),
        },
        // TODO: Add back in when we have a backend endpoint
        // {
        //   icon: DeleteOutlined,
        //   title: 'Archive',
        //   onClick: () => onClickDelete?.(calculator.id),
        // },
      ];
    },
    [CalculatorTypeSlug, navigate]
  );
  onClickDelete;

  return (
    <TableRow onClick={() => navigate(`../tools/${CalculatorTypeSlug[calculator.type]}/${calculator.id}/edit`)}>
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
