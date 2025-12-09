import { Autocomplete, TextField, ToggleButton } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { useCallback } from 'react';
import { Control, Controller, UseFormSetValue, useFormState, useWatch } from 'react-hook-form';
import { DateFormat, industryOptions, Modal, YesNoOptions } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { IndividualBusinessDetailsSchemaType } from '../../../../schemas';
import { AbnLookupDrawer, AbnLookupDrawerProps } from '../../../AbnLookup/AbnLookupDrawer.component';
import { LayoutGrid } from '../../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../../common/LayoutGrid/LayoutGridItem';
import { AbnField } from '../../../Forms/AbnField.component';
import { AddressField } from '../../../Forms/AddressField/AddressField.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../../Forms/ToggleButtonField.component';

interface IndividualBusinessDetailsContentProps {
  control: Control<IndividualBusinessDetailsSchemaType>;
  enableSearch?: boolean;
  setValue: UseFormSetValue<IndividualBusinessDetailsSchemaType>;
}

export const IndividualBusinessDetailsContent = ({
  control,
  enableSearch = false,
  setValue,
}: IndividualBusinessDetailsContentProps) => {
  const { errors } = useFormState({ control });
  const [open, close] = useModal(Modal.SearchAbnDrawer);

  const [abn, isGstRegistered] = useWatch({ control, name: ['abn', 'isGstRegistered'] });

  const handleSelectAbn: AbnLookupDrawerProps['onSelected'] = useCallback(
    (selected) => {
      setValue('abn', selected.abn ?? '');
      setValue('abnRegistrationDate', selected.abnRegistered ? new Date(selected.abnRegistered) : null);
      setValue('gstRegistrationDate', selected.gstRegistered ? new Date(selected.gstRegistered) : null);
      setValue('isGstRegistered', !!selected.gstRegistered);
      close();
    },
    [close, setValue]
  );

  return (
    <>
      <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <FieldWrapper
          fieldId={'abn'}
          label={'ABN'}
          error={!!errors.abn}
          errorMessage={errors.abn?.message}
          renderField={(error, id) => (
            <AbnField
              id={id}
              control={control}
              name={'abn'}
              error={error}
              onSearch={open}
              showSearchButton={enableSearch}
            />
          )}
        />

        <FieldWrapper
          fieldId={'abnRegistrationDate'}
          label={'ABN Registration Date'}
          error={!!errors.abnRegistrationDate}
          errorMessage={errors.abnRegistrationDate?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'abnRegistrationDate'}
              render={({ field: { value, onChange, ...field } }) => (
                <DesktopDatePicker
                  format={DateFormat.DAY_MONTH_YEAR}
                  value={value ?? null}
                  onChange={(value) => {
                    onChange(value);
                  }}
                  maxDate={new Date()}
                  {...field}
                  slotProps={{
                    textField: {
                      error,
                      id: 'abnRegistrationDate',
                    },
                  }}
                />
              )}
            />
          )}
        />

        <LayoutGridItem breakPoints={{ xs: 0, md: 4 }} />

        <FieldWrapper
          fieldId={'isGstRegistered'}
          label={'GST Registered'}
          error={!!errors.isGstRegistered}
          errorMessage={errors.isGstRegistered?.message}
          renderField={() => (
            <ToggleButtonField name="isGstRegistered" control={control}>
              {YesNoOptions.map((option) => (
                <ToggleButton key={option.label} value={option.value}>
                  {option.label}
                </ToggleButton>
              ))}
            </ToggleButtonField>
          )}
        />

        {isGstRegistered && (
          <FieldWrapper
            fieldId={'gstRegistrationDate'}
            label={'GST Registration Date'}
            error={!!errors.gstRegistrationDate}
            errorMessage={errors.gstRegistrationDate?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'gstRegistrationDate'}
                render={({ field: { value, onChange, ...field } }) => (
                  <DesktopDatePicker
                    format={DateFormat.DAY_MONTH_YEAR}
                    value={value ?? null}
                    onChange={(value) => {
                      onChange(value);
                    }}
                    maxDate={new Date()}
                    {...field}
                    slotProps={{
                      textField: {
                        error,
                        id: 'gstRegistrationDate',
                      },
                    }}
                  />
                )}
              />
            )}
          />
        )}

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'anzsicCode'}
            label={'Industry'}
            error={!!errors.anzsicCode}
            errorMessage={errors.anzsicCode?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'anzsicCode'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'anzsicCode'}
                    onChange={(_, data) => {
                      onChange(data?.value ?? null);
                    }}
                    value={industryOptions.find((o) => o.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={industryOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <AddressField fieldId={'address'} label={'Primary Business Location'} name={'address'} />
        </LayoutGridItem>
      </LayoutGrid>

      <AbnLookupDrawer onSelected={handleSelectAbn} value={abn} />
    </>
  );
};
