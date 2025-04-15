import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { StyledTableRow } from '../../../Tables/StyledTableRow.component';

interface ServiceRatiosTableProps {
  label: string;
  serviceRatio?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.ServicingRatios;
}

export const ServiceRatiosTable = ({ serviceRatio, label }: ServiceRatiosTableProps) => {
  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>{label} Servicing Ratios</Typography>

      <TableContainer>
        <Table data-testid="servicing-ratios-table">
          <TableHead>
            <TableRow sx={{ cursor: 'auto' }}>
              <TableCell>&nbsp;</TableCell>
              {serviceRatio?.years.map((year) => (
                <TableCell key={year} align={'right'} width="160px">
                  <Typography variant={'body2'}>{year}</Typography>
                </TableCell>
              ))}
            </TableRow>
          </TableHead>
          <TableBody>
            {serviceRatio?.data.map((data) => (
              <StyledTableRow key={data.label} noCursor noHover>
                <TableCell>
                  <Typography>{data.label}</Typography>
                </TableCell>
                {data.values.map((value, index) => (
                  <TableCell key={index} align={'right'}>
                    <Typography>{value.data}</Typography>
                  </TableCell>
                ))}
              </StyledTableRow>
            ))}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
