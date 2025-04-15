import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { format } from 'date-fns';
import { useMemo } from 'react';

export const AbnCurrentBusinessEntityTable = ({
  businessEntityDetails,
}: {
  businessEntityDetails: App.Nodifi.Abr.Data.BusinessEntity;
}) => {
  const currentBusinessNames = useMemo(
    () => businessEntityDetails['businessName']?.filter((f) => !f.effectiveTo),
    [businessEntityDetails]
  );

  const hasCurrentBusinessNames = currentBusinessNames && currentBusinessNames.length > 0;

  return (
    hasCurrentBusinessNames && (
      <Stack direction={'column'}>
        <Typography variant="body2" sx={{ marginTop: 1 }}>
          Business Names
        </Typography>
        <TableContainer>
          <Table sx={{ '& tr:last-child td': { borderBottom: 'none' } }}>
            <TableHead>
              <TableRow>
                <TableCell>Name</TableCell>
                <TableCell width={120}>From</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {currentBusinessNames.map((data, index) => (
                <TableRow key={`current-business-table-${index}`}>
                  <TableCell sx={{ textWrap: 'nowrap' }}>
                    <Typography>{data.organisationName}</Typography>
                  </TableCell>
                  <TableCell>{format(data.effectiveFrom, 'dd MMM yyyy')}</TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      </Stack>
    )
  );
};
