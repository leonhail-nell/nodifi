import { Autocomplete, TextField, ToggleButton } from '@mui/material';
import { EnablementEnumsPolicyProvider } from '@nodifi/types';
import { Controller, useFormContext } from 'react-hook-form';
import { PolicyEditFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

export const PolicyEditForm = () => {
  const {
    formState: { errors },
    register,
    control,
  } = useFormContext<PolicyEditFormSchemaType>();

  return (
    <LayoutGrid columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
      <FieldWrapper
        fieldId={'premium'}
        label={'Premium'}
        error={!!errors.premium}
        errorMessage={errors.premium?.message}
        renderField={(error, id) => (
          <CurrencyField
            name={'premium'}
            control={control}
            id={id}
            decimalScale={2}
            placeholder={'0.00'}
            error={error}
          />
        )}
      />
      <FieldWrapper
        fieldId={'provider'}
        label={'Provider'}
        error={!!errors.provider}
        errorMessage={errors.provider?.message}
        renderField={(error, id) => (
          <Controller
            control={control}
            name="provider"
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id={id}
                freeSolo
                onInputChange={(_, data) => {
                  onChange(data);
                }}
                value={value}
                options={Object.values(EnablementEnumsPolicyProvider)}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                filterSelectedOptions
                handleHomeEndKeys
                selectOnFocus
              />
            )}
          />
        )}
      />
      <FieldWrapper
        fieldId={'financed'}
        label={'Financed'}
        error={!!errors.isFinanced}
        errorMessage={errors.isFinanced?.message}
        renderField={(_, id) => (
          <ToggleButtonField name={'isFinanced'} control={control} id={id}>
            <ToggleButton sx={{ flexGrow: 1 }} value={true}>
              Yes
            </ToggleButton>
            <ToggleButton sx={{ flexGrow: 1 }} value={false}>
              No
            </ToggleButton>
          </ToggleButtonField>
        )}
      />
      <LayoutGridItem breakPoints={{ xs: 12 }}>
        <FieldWrapper
          fieldId={'policyDescription'}
          label={'Policy Description'}
          error={!!errors.description}
          errorMessage={errors.description?.message}
          renderField={(error, id) => (
            <TextField id={id} {...register('description')} error={error} multiline rows={4} />
          )}
        />
      </LayoutGridItem>
    </LayoutGrid>
  );
};
