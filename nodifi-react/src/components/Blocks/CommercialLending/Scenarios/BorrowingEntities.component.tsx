import { StyledTableRow } from '@/components';
import { Add } from '@mui/icons-material';
import { LoadingButton, LoadingButtonProps } from '@mui/lab';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';

interface BorrowingEntitiesProps {
  borrowingEntities?: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData['entities'];
  addBorrowingEntityButtonProps?: Omit<LoadingButtonProps, 'startIcon' | 'variant'>;
  onClickBorrowingEntity?: (
    entity: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioEntityData
  ) => void;
}

export const BorrowingEntities = ({
  addBorrowingEntityButtonProps,
  onClickBorrowingEntity,
  borrowingEntities = [],
}: BorrowingEntitiesProps) => {
  return (
    <Stack spacing={2}>
      <Stack direction={'row'} justifyContent={'space-between'}>
        <Typography variant="h2">Borrowing Entities</Typography>

        <LoadingButton startIcon={<Add />} variant={'light'} {...addBorrowingEntityButtonProps}>
          Borrowing Entity
        </LoadingButton>
      </Stack>

      <Typography>
        Enter the current and proposed lending facilities relevant for the business entities on the application.
      </Typography>

      <TableContainer>
        <Table id="borrowing-entities">
          <TableHead>
            <TableRow sx={{ cursor: 'auto' }}>
              <TableCell>Business</TableCell>
              <TableCell align={'right'}>Existing Lending</TableCell>
              <TableCell align={'right'}>Existing Repayment</TableCell>
              <TableCell align={'right'}>Proposed Lending</TableCell>
              <TableCell align={'right'}>Proposed Repayment</TableCell>
              <TableCell align={'right'}>Facility Count</TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {borrowingEntities.length > 0 ? (
              borrowingEntities.map((entity) => (
                <TableRow key={entity.id} onClick={() => onClickBorrowingEntity?.(entity)}>
                  <TableCell>
                    <Typography>{entity.business.legalEntityName}</Typography>
                  </TableCell>
                  <TableCell align="right">{entity.existingLending.currency}</TableCell>
                  <TableCell align="right">{entity.existingRepayment.currency}</TableCell>
                  <TableCell align="right">{entity.proposedLending.currency}</TableCell>
                  <TableCell align="right">{entity.proposedRepayment.currency}</TableCell>
                  <TableCell align="right">{entity.facilities.length}</TableCell>
                </TableRow>
              ))
            ) : (
              <StyledTableRow>
                <TableCell colSpan={6}>
                  <Typography>No borrowing entities found.</Typography>
                </TableCell>
              </StyledTableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
