import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { NodifiEnumValuesRelationship } from '@nodifi/types';
import { memo, useMemo } from 'react';
import { formatPhoneWithPattern } from '../../../utils';
import { ActionsMenu } from '../../common/ActionsMenu.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

interface ReferencesTableProps {
  references?: App.ApplicationForms.References.Data.Responses.ReferenceData[];
  onEdit?: (row: App.ApplicationForms.References.Data.Responses.ReferenceData) => void;
  onDelete?: (row: App.ApplicationForms.References.Data.Responses.ReferenceData) => void;
  readOnly?: boolean;
}

interface ReferenceRowProps extends ReferencesTableProps {
  row: App.ApplicationForms.References.Data.Responses.ReferenceData;
  noBorderBottom?: boolean;
}

const ReferenceRow = memo(({ row, onEdit, onDelete, readOnly = false, noBorderBottom = false }: ReferenceRowProps) => {
  const referenceActions = useMemo(() => {
    return [
      {
        title: 'Edit',
        onClick: () => onEdit?.(row),
      },
      {
        title: 'Delete',
        onClick: () => onDelete?.(row),
      },
    ];
  }, [onDelete, onEdit, row]);

  const displayRelationship = useMemo(() => {
    switch (row.relationship) {
      case NodifiEnumValuesRelationship.LandlordPrivate:
        return 'Private';
      case NodifiEnumValuesRelationship.LandlordREAgent:
        return 'Agent';
      case NodifiEnumValuesRelationship.Accountant:
        return '';
      default:
        return row.relationship;
    }
  }, [row.relationship]);

  return (
    <StyledTableRow
      id={`reference-${row.id}`}
      noHover={readOnly}
      noCursor={readOnly}
      noBorderBottom={noBorderBottom}
      onClick={(e) => (readOnly ? e.preventDefault() : onEdit?.(row))}
    >
      <TableCell scope="row">
        <Typography>{row.kind?.name}</Typography>
        <Typography color={'text.secondary'}>{displayRelationship}</Typography>
      </TableCell>
      <TableCell scope="row">
        <Stack>
          <Typography>{row.name}</Typography>
          <Typography color={'text.secondary'}>{row.businessName}</Typography>
        </Stack>
      </TableCell>
      <TableCell scope="row">
        <Stack>
          <Typography>{row.address?.addressLine1}</Typography>
          <Typography>{row.address?.addressLine2}</Typography>
        </Stack>
      </TableCell>
      <TableCell scope="row">
        <Stack>
          <Typography>{formatPhoneWithPattern(row.phone)}</Typography>
          <Typography>{row.email}</Typography>
        </Stack>
      </TableCell>
      {!readOnly && (
        <TableCell scope="row" size="small">
          <ActionsMenu actions={referenceActions} />
        </TableCell>
      )}
    </StyledTableRow>
  );
});

export const ReferencesTable = ({ references = [], onDelete, onEdit, readOnly = false }: ReferencesTableProps) => {
  return (
    <TableContainer sx={{ width: '100%' }}>
      <Table data-testid="references-table">
        <TableHead>
          <TableRow>
            <TableCell size="small" width={180} sx={{ minWidth: 115 }}>
              <Typography variant="body2">Reference Type</Typography>
            </TableCell>
            <TableCell size="small" sx={{ minWidth: 130 }}>
              <Typography variant="body2">Contact Name</Typography>
            </TableCell>
            <TableCell size="small" sx={{ minWidth: 200 }}>
              <Typography variant="body2">Address</Typography>
            </TableCell>
            <TableCell size="small">
              <Typography variant="body2">Contact</Typography>
            </TableCell>
            {!readOnly && <TableCell size="small" width={55} />}
          </TableRow>
        </TableHead>

        <TableBody>
          {references.length ? (
            references.map((reference, index) => (
              <ReferenceRow
                key={reference.id}
                row={reference}
                onEdit={onEdit}
                onDelete={onDelete}
                readOnly={readOnly}
                noBorderBottom={references.length - 1 === index}
              />
            ))
          ) : (
            <StyledTableRow noHover noCursor noBorderBottom>
              <TableCell scope="row" colSpan={5}>
                <Typography>No references found.</Typography>
              </TableCell>
            </StyledTableRow>
          )}
        </TableBody>
      </Table>
    </TableContainer>
  );
};
