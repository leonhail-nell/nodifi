import Add from '@mui/icons-material/Add';
import {
  Button,
  ButtonProps,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { StyledTableRow } from '../../../Tables/StyledTableRow.component';

interface BorrowingEntitiesProps {
  borrowingEntities?: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioEntityData[];
  totalExistingAmountFinanced?: App.Data.MoneyData;
  totalExistingMonthlyRepayment?: App.Data.MoneyData;
  totalProposedAmountFinanced?: App.Data.MoneyData;
  totalProposedMonthlyRepayment?: App.Data.MoneyData;
  totalFacilityCount?: number;
  addBorrowingEntityButtonProps?: Omit<ButtonProps, 'startIcon' | 'variant'>;
  onClickBorrowingEntity?: (
    entity: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioEntityData
  ) => void;
}

export const BorrowingEntities = ({
  addBorrowingEntityButtonProps,
  onClickBorrowingEntity,
  borrowingEntities = [],
  totalExistingAmountFinanced,
  totalExistingMonthlyRepayment,
  totalProposedAmountFinanced,
  totalProposedMonthlyRepayment,
  totalFacilityCount = 0,
}: BorrowingEntitiesProps) => {
  return (
    <Stack spacing={2}>
      <Stack direction={'row'} justifyContent={'space-between'}>
        <Typography variant="h2">Borrowers</Typography>

        <Button startIcon={<Add />} variant={'light'} {...addBorrowingEntityButtonProps}>
          Borrowing Entity
        </Button>
      </Stack>

      <Typography>
        Enter the current and proposed lending facilities relevant for the business entities and individuals on the
        application.
      </Typography>

      <TableContainer>
        <Table id="borrowing-entities">
          <TableHead>
            <TableRow sx={{ cursor: 'auto', '& th': { verticalAlign: 'bottom' } }}>
              <TableCell width={'32%'}>Business</TableCell>
              <TableCell width={'14%'} align={'right'}>
                Existing Position
              </TableCell>
              <TableCell width={'13%'} align={'right'}>
                Existing Monthly Repayment
              </TableCell>
              <TableCell width={'14%'} align={'right'}>
                Proposed Position
              </TableCell>
              <TableCell width={'15%'} align={'right'}>
                Proposed Monthly Repayment
              </TableCell>
              <TableCell width={'12%'} align={'right'}>
                Facility Count
              </TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {borrowingEntities.length > 0 ? (
              borrowingEntities.map((entity) => (
                <TableRow key={entity.id} onClick={() => onClickBorrowingEntity?.(entity)}>
                  <TableCell data-testid="business-name">
                    <Typography>{entity.borrower.name}</Typography>
                  </TableCell>
                  <TableCell data-testid="existing-lending" align="right">
                    {entity.existingAmountFinanced.currency}
                  </TableCell>
                  <TableCell data-testid="existing-monthly" align="right">
                    {entity.existingMonthlyRepayment.currency}
                  </TableCell>
                  <TableCell data-testid="proposed-lending" align="right">
                    {entity.proposedAmountFinanced.currency}
                  </TableCell>
                  <TableCell data-testid="proposed-monthly" align="right">
                    {entity.proposedMonthlyRepayment.currency}
                  </TableCell>
                  <TableCell data-testid="facility-count" align="right">
                    {entity.totalFacilities}
                  </TableCell>
                </TableRow>
              ))
            ) : (
              <StyledTableRow noCursor noHover noBorderBottom>
                <TableCell colSpan={6}>
                  <Typography sx={{ color: (theme) => theme.palette.text.secondary }}>
                    No borrowing entities.
                  </Typography>
                </TableCell>
              </StyledTableRow>
            )}
            {borrowingEntities.length > 0 && (
              <StyledTableRow noCursor noHover noBorderBottom>
                <TableCell data-testid="business-name">
                  <Typography variant="body2">Total</Typography>
                </TableCell>
                <TableCell data-testid="existing-lending" align="right">
                  <Typography variant="body2">{totalExistingAmountFinanced?.currency}</Typography>
                </TableCell>
                <TableCell data-testid="existing-monthly" align="right">
                  <Typography variant="body2">{totalExistingMonthlyRepayment?.currency}</Typography>
                </TableCell>
                <TableCell data-testid="proposed-lending" align="right">
                  <Typography variant="body2">{totalProposedAmountFinanced?.currency}</Typography>
                </TableCell>
                <TableCell data-testid="proposed-monthly" align="right">
                  <Typography variant="body2">{totalProposedMonthlyRepayment?.currency}</Typography>
                </TableCell>
                <TableCell data-testid="facility-count" align="right">
                  <Typography variant="body2">{totalFacilityCount}</Typography>
                </TableCell>
              </StyledTableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
