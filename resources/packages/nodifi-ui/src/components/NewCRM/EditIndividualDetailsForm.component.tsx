import { Checkbox, FormControlLabel, MenuItem, Select, Stack, TextField, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { useState } from 'react';
import { TextEditorField } from '../../components';
import { DateFormat } from '../../constants';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const EditIndividualDetailsForm = () => {
  const [soleTrader, setSoleTrader] = useState(true);

  return (
    <Stack spacing={1}>
      <Typography variant={'h3'}>Personal Details</Typography>
      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
        <FieldWrapper
          fieldId={'firstName'}
          label={'First Name'}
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
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
        <FieldWrapper
          fieldId={'phone'}
          label={'Phone'}
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
        <LayoutGridItem breakPoints={{ xs: 12, sm: 8 }}>
          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            renderField={(error, id) => <TextField id={id} error={error} />}
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
          <FieldWrapper
            fieldId={'dateOfBirth'}
            label={'Date of Birth'}
            renderField={() => <DesktopDatePicker onChange={() => {}} format={DateFormat.DAY_MONTH_YEAR} />}
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
          <FormControlLabel
            sx={{
              pt: 2.5,
            }}
            control={
              <Checkbox
                checked={soleTrader}
                onChange={(_, value) => {
                  setSoleTrader(value);
                }}
              />
            }
            label="Sole Trader"
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'residentialAddress'}
            label={'Residential Address'}
            renderField={(error, id) => <TextField id={id} error={error} />}
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'postalAddress'}
            label={'Postal Address'}
            renderField={(error, id) => <TextField id={id} error={error} />}
          />
        </LayoutGridItem>
      </LayoutGrid>

      {soleTrader && (
        <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
          <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
            <Typography variant={'h3'}>Sole Trader</Typography>
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
            <FieldWrapper
              label={'ABN'}
              fieldId={'abn'}
              renderField={(error, id) => <TextField id={id} error={error} />}
            />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              label={'Legal Entity Name'}
              fieldId={'legalEntityName'}
              renderField={(error, id) => <TextField id={id} error={error} />}
            />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              label={'Business Name'}
              fieldId={'businessName'}
              renderField={(error, id) => <TextField id={id} error={error} />}
            />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId={'businessAddress'}
              label={'Primary Business Location'}
              renderField={(error, id) => <TextField id={id} error={error} />}
            />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId={'website'}
              label={'Website'}
              renderField={(error, id) => <TextField id={id} error={error} />}
            />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
            <FieldWrapper
              fieldId={'abnDateRegistered'}
              label={'ABN Registration Date'}
              renderField={() => <DesktopDatePicker onChange={() => {}} format={DateFormat.DAY_MONTH_YEAR} />}
            />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
            <FieldWrapper
              fieldId={'gstDateRegistered'}
              label={'GST Registration Date'}
              renderField={() => <DesktopDatePicker onChange={() => {}} format={DateFormat.DAY_MONTH_YEAR} />}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12 }}>
        <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
          <Typography variant={'h4'}>Business Background</Typography>
        </LayoutGridItem>
        <FieldWrapper
          fieldId={'businessBackground'}
          renderField={() => (
            <TextEditorField
              sx={(theme) => ({
                minHeight: theme.spacing(30),
              })}
            />
          )}
        />
      </LayoutGrid>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
        <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
          <Typography variant={'h4'}>Introducer Setup</Typography>
        </LayoutGridItem>

        <FieldWrapper
          fieldId={'agreementType'}
          label={'Agreement Type'}
          renderField={() => (
            <Select>
              <MenuItem value={'Private - Paid'}>Private - Paid</MenuItem>
            </Select>
          )}
        />
        <FieldWrapper
          fieldId={'introducerCategory'}
          label={'Introducer Category'}
          renderField={() => (
            <Select>
              <MenuItem value={'Private - Paid'}>Private - Paid</MenuItem>
            </Select>
          )}
        />
        <FieldWrapper
          fieldId={'otherCategory'}
          label={'Other Category'}
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
      </LayoutGrid>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
        <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
          <Typography variant={'h6'}>Accounts Information</Typography>
        </LayoutGridItem>
        <FieldWrapper
          fieldId={'primaryEmail'}
          label={'Primary Email'}
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
        <FieldWrapper
          fieldId={'secondaryEmail'}
          label={'Secondary Email'}
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
      </LayoutGrid>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
        <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
          <Typography variant={'h6'}>Bank Account Details</Typography>
          <Typography color="text.secondary">
            Add some text describing when these details are used by the system.
          </Typography>
        </LayoutGridItem>
        <FieldWrapper
          fieldId={'accountName'}
          label={'Account Name'}
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
        <FieldWrapper fieldId={'bsb'} label={'BSB'} renderField={(error, id) => <TextField id={id} error={error} />} />
        <FieldWrapper
          fieldId={'accountNumber'}
          label={'Account Number'}
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
      </LayoutGrid>
    </Stack>
  );
};
