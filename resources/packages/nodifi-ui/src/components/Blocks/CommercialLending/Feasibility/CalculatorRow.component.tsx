import { TableCell, TableRow, Typography } from '@mui/material';
import { format } from 'date-fns';
import { ActionsMenu, ActionsProps } from '../../../common/ActionsMenu.component';

export const CalculatorRow = ({
  calculator,
  onClickRow,
  actions,
}: {
  calculator: App.Calculators.Data.CalculatorData;
  onClickRow: (calculator: App.Calculators.Data.CalculatorData) => void;
  actions: (calculator: App.Calculators.Data.CalculatorData) => ActionsProps[];
}) => {
  return (
    <TableRow onClick={() => onClickRow(calculator)}>
      <TableCell>
        <Typography>{calculator.type}</Typography>
      </TableCell>
      <TableCell>
        <Typography>{calculator.description}</Typography>
      </TableCell>
      <TableCell>{format(calculator.createdAt, 'dd/MM/yyyy')}</TableCell>
      <TableCell size={'small'}>
        <ActionsMenu actions={actions(calculator)} />
      </TableCell>
    </TableRow>
  );
};
