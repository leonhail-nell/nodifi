import { headers } from '@/constants';
import { ParseNameSearchResultsInterface } from '@/utils';
import { Box, Table, TableBody, TableCell, TableContainer, TableHead, TableRow } from '@mui/material';
import { ReactElement } from 'react';
import { AbnLookupTableProps } from './AbnLookupTable.types';

export const AbnLookupTable = ({ nameResults, selected, onSelect }: AbnLookupTableProps): ReactElement => {
  return (
    <TableContainer sx={{ maxHeight: 700 }}>
      <Table id="AbnSearchTable" stickyHeader aria-label="sticky table">
        <TableHead>
          <TableRow sx={{ fontSize: '14px', fontWeight: 700 }}>
            {headers?.length &&
              headers.map((header) => (
                <TableCell
                  sx={(theme) => ({
                    backgroundColor: theme.palette.grey[100],
                    py: '10px',
                  })}
                  key={header.id}
                  align={header.align}
                  style={{ minWidth: header.minWidth }}
                >
                  {header.text}
                </TableCell>
              ))}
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
                  {headers?.length &&
                    headers.map((header) => {
                      return (
                        <TableCell
                          sx={{ fontWeight: 400, fontSize: '14px', py: '14px' }}
                          key={header.id}
                          align={header.align}
                        >
                          {result[header.field as keyof ParseNameSearchResultsInterface]}
                        </TableCell>
                      );
                    })}
                </TableRow>
              );
            })}
        </TableBody>
      </Table>
      {nameResults.length === 0 && <Box sx={{ width: '100%', textAlign: 'center', p: '20px' }}>No Results Found</Box>}
    </TableContainer>
  );
};
