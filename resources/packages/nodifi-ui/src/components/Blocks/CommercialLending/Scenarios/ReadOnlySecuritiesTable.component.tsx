import {
  Chip,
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

interface SecuritiesTableProps {
  securities?: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData[];
}

export const ReadOnlySecuritiesTable = ({ securities = [] }: SecuritiesTableProps) => {
  return (
    <Stack spacing={2}>
      <Stack direction={'row'} justifyContent={'space-between'}>
        <Typography variant="h2">Securities</Typography>
      </Stack>
      <TableContainer>
        <Table id="commercial-scenario-securities">
          <TableHead>
            <TableRow sx={{ cursor: 'auto' }}>
              <TableCell width={'16%'}>Description</TableCell>
              <TableCell width={'29%'}>Owner</TableCell>
              <TableCell>Comments</TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {securities.length > 0 ? (
              securities?.map(
                (security: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData) => (
                  <TableRow key={security.id}>
                    <TableCell data-testid="description" width={'25%'}>
                      <Stack direction="row" spacing={1}>
                        {!security.hasFacilities && <Chip size="small" variant="warning" label="Unused" />}
                        <Typography>{security.descriptionWithKey}</Typography>
                      </Stack>
                    </TableCell>
                    <TableCell data-testid="owner" width={'20%'}>
                      <Typography>{security.ownerName}</Typography>
                    </TableCell>
                    <TableCell data-testid="comments">
                      <Typography
                        sx={{
                          display: '-webkit-box',
                          overflow: 'hidden',
                          WebkitBoxOrient: 'vertical',
                          WebkitLineClamp: 2,
                        }}
                      >
                        {security.comments}
                      </Typography>
                    </TableCell>
                  </TableRow>
                )
              )
            ) : (
              <StyledTableRow noCursor noHover noBorderBottom>
                <TableCell colSpan={6}>
                  <Typography sx={{ color: (theme) => theme.palette.text.secondary }}>No securities found.</Typography>
                </TableCell>
              </StyledTableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
