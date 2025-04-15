import MoreTime from '@mui/icons-material/MoreTime';
import { TableCell, TableHead, TableRow, Tooltip } from '@mui/material';
import { FinancialAnalysisTableData } from '../../../../types';

export interface AnalysisHeaderProps {
  headers?: FinancialAnalysisTableData['headers'];
}

export const AnalysisTableHeader = ({ headers }: AnalysisHeaderProps) => {
  return (
    <TableHead>
      <TableRow sx={{ cursor: 'auto' }}>
        <TableCell width={250}>&nbsp;</TableCell>
        {headers?.map((header, index) => (
          <TableCell key={index} align={'right'}>
            {header.isAnnualised && (
              <Tooltip title={'Annualised Data'} sx={{ marginRight: 1, verticalAlign: 'top' }}>
                <MoreTime color={'info'} fontSize={'small'} />
              </Tooltip>
            )}
            {header.title}
          </TableCell>
        ))}
      </TableRow>
    </TableHead>
  );
};
