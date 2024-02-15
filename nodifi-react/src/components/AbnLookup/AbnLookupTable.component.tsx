import { Box, Chip, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { ReactElement } from 'react';
import { AbnLookupTableProps } from './AbnLookupTable.types';

export const AbnLookupTable = ({ nameResults, selected, onSelect }: AbnLookupTableProps): ReactElement => {
  return (
    <TableContainer>
      <Table id="AbnSearchTable" stickyHeader aria-label="sticky table">
        <TableHead>
          <TableRow>
            <TableCell>ABN</TableCell>
            <TableCell />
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
                  <TableCell width={120} sx={{ textWrap: 'nowrap' }}>
                    <Typography>{result.abn}</Typography>
                  </TableCell>
                  <TableCell sx={{ paddingLeft: 0 }}>
                    <Chip
                      size="small"
                      sx={(theme) => ({
                        backgroundColor:
                          result.status === 'Cancelled' ? theme.palette.error.lighter : theme.palette.primary.lighter,
                        color: result.status === 'Cancelled' ? theme.palette.error.main : theme.palette.primary.main,
                      })}
                      label={result.status}
                    />
                  </TableCell>
                  <TableCell>{result.name}</TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }}>
                    {result.state} {result.postcode}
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
