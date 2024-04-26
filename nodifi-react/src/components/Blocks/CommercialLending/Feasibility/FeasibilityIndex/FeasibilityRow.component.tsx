import { CalculatorRow, StyledTableRow } from '@/components';
import { TypeOfCalculatorsEnumsCalculatorType } from '@/types/enums';
import { TableCell, Typography } from '@mui/material';
import { Fragment } from 'react';

export type FeasibilityFilters = {
  tool?: TypeOfCalculatorsEnumsCalculatorType;
  createdAt?: string;
};

export const FeasibilityRow = ({
  entity,
  onClickDelete,
}: {
  entity:
    | App.ApplicationForms.Feasibility.Data.BusinessCalculatorData
    | App.ApplicationForms.Feasibility.Data.PersonCalculatorData;
  onClickDelete?: (calculator: string) => void;
}) => {
  return (
    <Fragment>
      <StyledTableRow>
        <TableCell colSpan={4}>
          <Typography variant={'body2'}>
            {'business' in entity ? entity.business.legalEntityName : entity.person.name}
          </Typography>
        </TableCell>
      </StyledTableRow>

      {entity.calculators.map((calculator) => (
        <CalculatorRow key={calculator.id} calculator={calculator} onClickDelete={onClickDelete} />
      ))}
    </Fragment>
  );
};
