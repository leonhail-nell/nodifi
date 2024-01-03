import {
  Box,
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
import { ReactElement } from 'react';
import { AbnLookupTableProps } from './AbnLookupTable.types';

export const AbnLookupTable = ({ nameResults, selected, onSelect }: AbnLookupTableProps): ReactElement => {
  return (
    <TableContainer>
      <Table id="AbnSearchTable" stickyHeader aria-label="sticky table">
        <TableHead>
          <TableRow>
            <TableCell>ABN</TableCell>
            <TableCell>Name</TableCell>
            <TableCell>Location</TableCell>
          </TableRow>
        </TableHead>
        <TableBody>
          {nameResults.length !== 0 &&
            nameResults.map((result, index) => {
              return (
                <TableRow
                  hover
                  tabIndex={-1}
                  key={index}
                  selected={selected === result.abn}
                  sx={{ cursor: 'pointer' }}
                  onClick={() => onSelect(result.abn)}
                >
                  <TableCell>
                    <Stack direction="row" spacing={1} alignItems="center" justifyContent="flex-start">
                      <Typography sx={{ minWidth: 110 }}>{result.abn}</Typography>
                      <Chip color={result.status === 'Cancelled' ? 'error' : 'primary'} label={result.status} />
                    </Stack>
                  </TableCell>
                  <TableCell>{result.name}</TableCell>
                  <TableCell>
                    {result.state}, {result.postcode}
                  </TableCell>
                </TableRow>
              );
            })}
        </TableBody>
      </Table>
      {nameResults.length === 0 && <Box sx={{ width: '100%', textAlign: 'center', p: '20px' }}>No Results Found</Box>}
    </TableContainer>
  );
};
