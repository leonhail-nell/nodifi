import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { useMemo } from 'react';
import { booleanToYesNoString } from '../../../utils';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

interface BusinessPartTableProps {
  data: App.Enablement.Data.Responses.BusinessPartData[];
}

export const BusinessPartTable = ({ data }: BusinessPartTableProps) => {
  const partTitle = useMemo(() => {
    switch (data[0]?.kind) {
      case NodifiEnumKindsPart.Partner:
        return 'Partners';
      case NodifiEnumKindsPart.Trustee:
        return 'Trustees';
      case NodifiEnumKindsPart.Director:
        return 'Directors';
      default:
        return 'Beneficial Owners';
    }
  }, [data]);

  const hasEntityType = useMemo(() => {
    return data[0]?.entityType;
  }, [data]);

  if (data.length === 0) return null;

  return (
    <Stack spacing={1} data-testid={'parts-table'}>
      <Typography variant={'h4'}>{partTitle}</Typography>

      <TableContainer>
        <Table>
          <TableHead>
            <StyledTableRow noCursor>
              <TableCell width={240}>{hasEntityType ? 'Entity Type' : 'Name'}</TableCell>
              <TableCell colSpan={5}>{hasEntityType ? 'Name' : 'Address'}</TableCell>
              {data[0]?.kind === NodifiEnumKindsPart.Director ? <TableCell>Owns Property</TableCell> : <TableCell />}
            </StyledTableRow>
          </TableHead>
          <TableBody>
            {data.map((row) => (
              <StyledTableRow key={row.id} noHover>
                <TableCell width={240}>{row.entityType ?? row.name}</TableCell>
                <TableCell colSpan={5}>{hasEntityType ? row.name : row.address}</TableCell>
                {data[0]?.kind === NodifiEnumKindsPart.Director ? (
                  <TableCell>{booleanToYesNoString(row.ownsProperty!)}</TableCell>
                ) : (
                  <TableCell />
                )}
              </StyledTableRow>
            ))}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
