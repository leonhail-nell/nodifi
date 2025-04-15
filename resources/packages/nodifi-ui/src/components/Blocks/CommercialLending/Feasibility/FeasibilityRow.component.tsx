import { TableCell, Typography } from '@mui/material';
import { Fragment } from 'react';
import { ActionsProps } from '../../../common/ActionsMenu.component';
import { StyledTableRow } from '../../../Tables/StyledTableRow.component';
import { CalculatorRow } from './CalculatorRow.component';

export const FeasibilityRow = ({
  entity,
  actions,
  onClickRow,
}: {
  entity:
    | App.ApplicationForms.Feasibility.Data.BusinessCalculatorData
    | App.ApplicationForms.Feasibility.Data.PersonCalculatorData;
  onClickRow: (calculator: App.Calculators.Data.CalculatorData) => void;
  actions: (calculator: App.Calculators.Data.CalculatorData) => ActionsProps[];
}) => {
  return (
    <Fragment>
      <StyledTableRow>
        <TableCell colSpan={4}>
          <Typography variant={'body2'}>{'business' in entity ? entity.business.name : entity.person.name}</Typography>
        </TableCell>
      </StyledTableRow>

      {entity.calculators.map((calculator) => (
        <CalculatorRow key={calculator.id} calculator={calculator} onClickRow={onClickRow} actions={actions} />
      ))}
    </Fragment>
  );
};
