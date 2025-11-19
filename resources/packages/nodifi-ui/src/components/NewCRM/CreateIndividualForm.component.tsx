import OpenInNewOutlined from '@mui/icons-material/OpenInNewOutlined';
import {
  Checkbox,
  FormControlLabel,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TextField,
  Typography,
} from '@mui/material';
import { useCallback, useState } from 'react';
import { StyledTableRow } from '../../components';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import individualsData from './individualsListMockData.json';

export const CreateIndividualForm = () => {
  const [duplicatesChecked, setDuplicatesChecked] = useState(false);

  const handleClickDuplicate = useCallback(() => {
    console.log('Duplicate Individual');
  }, []);

  return (
    <Stack spacing={1}>
      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
        <FieldWrapper
          fieldId={'firstName'}
          label={'First Name'}
          labelAdornment={
            <Typography variant="small" fontStyle={'italic'}>
              Required
            </Typography>
          }
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
        <FieldWrapper
          fieldId={'middleName'}
          label={'Middle Name'}
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
        <FieldWrapper
          fieldId={'lastName'}
          label={'Last Name'}
          labelAdornment={
            <Typography variant="small" fontStyle={'italic'}>
              Required
            </Typography>
          }
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
        <FieldWrapper
          fieldId={'preferredName'}
          label={'Preferred Name'}
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
        <FieldWrapper
          fieldId={'phone'}
          label={'Phone'}
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            renderField={(error, id) => <TextField id={id} error={error} />}
          />
        </LayoutGridItem>
      </LayoutGrid>
      <Stack spacing={1}>
        <Typography variant="h4" color="warning">
          Duplicate Records Found
        </Typography>
        <Typography color="text.secondary">
          Existing individuals have been found which match the name or contact details, please check the results prior
          to creating the record.
        </Typography>

        <TableContainer sx={{ flex: 1, maxHeight: { xs: '60vh', md: '70vh' } }}>
          <Table>
            <TableBody>
              {individualsData?.data.map((individual, index) => (
                <StyledTableRow
                  onClick={handleClickDuplicate}
                  noHover
                  key={individual.id}
                  noBorderBottom={individualsData.data.length === index + 1}
                >
                  <TableCell>
                    <Typography noWrap variant="body2">
                      {individual.name}
                    </Typography>
                  </TableCell>
                  <TableCell sx={{ maxWidth: 250 }}>
                    <Typography variant="small" noWrap>
                      {individual.email}
                    </Typography>
                  </TableCell>
                  <TableCell sx={{ maxWidth: 120 }}>
                    <Typography variant="small" noWrap>
                      {individual.phone}
                    </Typography>
                  </TableCell>
                  <TableCell width={10}>
                    <OpenInNewOutlined color={'info'} fontSize={'small'} />
                  </TableCell>
                </StyledTableRow>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
        <FormControlLabel
          control={
            <Checkbox
              checked={duplicatesChecked}
              onChange={(_, value) => {
                setDuplicatesChecked(value);
              }}
            />
          }
          label="Duplicates checked"
        />
      </Stack>
    </Stack>
  );
};
