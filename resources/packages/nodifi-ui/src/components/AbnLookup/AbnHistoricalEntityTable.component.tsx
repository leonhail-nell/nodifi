import { Table, TableBody, TableCell, TableContainer, TableHead, TableRow } from '@mui/material';
import { getAbnHistoricalEntityTable } from '@nodifi/utils';
import { AbnBusinessDetailsHistorical } from '../../constants';

export const AbnHistoricalEntityTable = ({
  businessEntityDetails,
}: {
  businessEntityDetails: App.Nodifi.Abr.Data.BusinessEntity;
}) => {
  return getAbnHistoricalEntityTable(businessEntityDetails, AbnBusinessDetailsHistorical).map(
    (entity, index) =>
      entity.data && (
        <TableContainer sx={{ marginBottom: 2 }} key={`historical-${index}`}>
          <Table sx={{ '& tr:last-child td': { borderBottom: 'none' } }}>
            <TableHead>
              <TableRow>
                <TableCell>{entity.headerText}</TableCell>
                <TableCell width={120}>From</TableCell>
                <TableCell width={120}>To</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {entity.data.map((data, index) => (
                <TableRow key={`${entity.headerText}-${index}`}>
                  <TableCell sx={{ textWrap: 'nowrap' }}>{data?.value}</TableCell>
                  <TableCell>{data?.startDate}</TableCell>
                  <TableCell>{data?.endDate}</TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      )
  );
};
