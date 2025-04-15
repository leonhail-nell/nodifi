import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { useNavigate } from 'react-router-dom';
import { StyledTableRow } from '../../../Tables/StyledTableRow.component';
import { ProposedFacilityRow } from './ProposedFacilityRow.component';

interface EditScenarioEntityProps {
  entity: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioEntityData;
}

export const EditScenarioEntity = ({ entity }: EditScenarioEntityProps) => {
  const navigate = useNavigate();

  return (
    <Stack spacing={2}>
      <Typography color={'text.secondary'}>Add all existing and new borrowing facilities for the business.</Typography>

      <Typography variant="h4">Existing Lending</Typography>

      <TableContainer>
        <Table id="existing-borrowing-entities">
          <TableHead>
            <TableRow sx={{ cursor: 'auto', '& th': { verticalAlign: 'bottom' } }}>
              <TableCell width={'5%'}>Facility</TableCell>
              <TableCell width={'17%'}>Product</TableCell>
              <TableCell width={'15%'}>Lender</TableCell>
              <TableCell width={'12%'} align="right">
                Amount Financed
              </TableCell>
              <TableCell width={'2%'}>Payout</TableCell>
              <TableCell width={'2%'} align="right">
                Rate
              </TableCell>
              <TableCell width={'10%'}>Term</TableCell>
              <TableCell width={'15%'}>Repayment Type</TableCell>
              <TableCell width={'10%'} align="right">
                Monthly
                <br />
                Repayment
              </TableCell>
              <TableCell width={'10%'} align="right">
                Buffered
                <br />
                Repayment
              </TableCell>
              <TableCell width={'2%'}></TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {entity.existingFacilities.map((facility) => (
              <TableRow key={facility.id} onClick={() => navigate(`./facilities/${facility.id}`)}>
                <TableCell>{facility.key}</TableCell>
                <TableCell>{facility.product}</TableCell>
                <TableCell>{facility.lender}</TableCell>
                <TableCell align="right">{facility.amountFinanced.currency}</TableCell>
                <TableCell>{facility.payout ? 'Yes' : 'No'}</TableCell>
                <TableCell align="right">{facility.rate}%</TableCell>
                <TableCell>{facility.term} Months</TableCell>
                <TableCell>{facility.repaymentType}</TableCell>
                <TableCell align="right">{facility.monthlyRepayment.currency}</TableCell>
                <TableCell align="right">{facility.bufferedRepayment.currency}</TableCell>
                <TableCell></TableCell>
              </TableRow>
            ))}
            {entity.existingFacilities.length > 0 && (
              <StyledTableRow noCursor noHover noBorderBottom>
                <TableCell>
                  <Typography variant="body2">Total</Typography>
                </TableCell>
                <TableCell></TableCell>
                <TableCell></TableCell>
                <TableCell align="right">
                  <Typography variant="body2">{entity.existingAmountFinanced.currency}</Typography>
                </TableCell>
                <TableCell></TableCell>
                <TableCell></TableCell>
                <TableCell></TableCell>
                <TableCell></TableCell>
                <TableCell align="right">
                  <Typography variant="body2">{entity.existingMonthlyRepayment.currency}</Typography>
                </TableCell>
                <TableCell align="right">
                  <Typography variant="body2">{entity.existingBufferedMonthlyRepayment.currency}</Typography>
                </TableCell>
                <TableCell></TableCell>
              </StyledTableRow>
            )}
            {entity.existingFacilities.length === 0 && (
              <StyledTableRow noHover noCursor noBorderBottom>
                <TableCell colSpan={11}>
                  <Typography sx={{ color: (theme) => theme.palette.text.secondary }}>No facilities found.</Typography>
                </TableCell>
              </StyledTableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>

      <Typography variant="h4">Proposed Lending</Typography>

      <TableContainer>
        <Table id="proposed-borrowing-entities">
          <TableHead>
            <TableRow sx={{ cursor: 'auto', '& th': { verticalAlign: 'bottom' } }}>
              <TableCell width={'5%'}>Facility</TableCell>
              <TableCell width={'16%'}>Product</TableCell>
              <TableCell width={'13%'}>Lender</TableCell>
              <TableCell width={'12%'} align="right">
                Amount Financed
              </TableCell>
              <TableCell width={'%12'} align="right">
                Rate
              </TableCell>
              <TableCell width={'10%'}>Term</TableCell>
              <TableCell width={'15%'}>Repayment Type</TableCell>
              <TableCell width={'5%'} align="right">
                Monthly
                <br />
                Repayment
              </TableCell>
              <TableCell width={'10%'} align="right">
                Buffered
                <br />
                Repayment
              </TableCell>
              <TableCell width={'2%'}></TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {entity.proposedFacilities.map((facility) => (
              <ProposedFacilityRow key={facility.id} facility={facility} />
            ))}
            {entity.proposedFacilities.length > 0 && (
              <StyledTableRow noCursor noHover noBorderBottom>
                <TableCell>
                  <Typography variant="body2">Total</Typography>
                </TableCell>
                <TableCell></TableCell>
                <TableCell></TableCell>
                <TableCell align="right">
                  <Typography variant="body2">{entity.proposedAmountFinanced.currency}</Typography>
                </TableCell>
                <TableCell></TableCell>
                <TableCell></TableCell>
                <TableCell></TableCell>
                <TableCell align="right">
                  <Typography variant="body2">{entity.proposedMonthlyRepayment.currency}</Typography>
                </TableCell>
                <TableCell align="right">
                  <Typography variant="body2">{entity.proposedBufferedMonthlyRepayment.currency}</Typography>
                </TableCell>
                <TableCell></TableCell>
              </StyledTableRow>
            )}
            {entity.proposedFacilities.length === 0 && (
              <StyledTableRow noHover noCursor noBorderBottom>
                <TableCell colSpan={11}>
                  <Typography sx={{ color: (theme) => theme.palette.text.secondary }}>No facilities found.</Typography>
                </TableCell>
              </StyledTableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
