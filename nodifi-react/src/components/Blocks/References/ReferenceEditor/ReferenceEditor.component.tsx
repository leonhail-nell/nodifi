import { FieldWrapper, ReferenceEditorProps } from '@/components';
import { RelationshipOptions } from '@/constants';
import { NodifiEnumValuesRelationship } from '@/types/enums';
import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import Grid from '@mui/material/Unstable_Grid2';
import { useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { z } from 'zod';
import { ReferenceEditorSchemaType, referenceEditorSchema } from './ReferenceEditor.schema';

export type ReferenceEditorForm = {
  referenceEditor: ReferenceEditorSchemaType;
};

export const referenceEditorFormSchema = z.object({
  referenceEditor: referenceEditorSchema,
});

export const ReferenceEditor = ({ referenceBaseType }: ReferenceEditorProps) => {
  const {
    formState: { errors },
    control,
    register,
    watch,
    setValue,
  } = useFormContext<ReferenceEditorForm, ReferenceEditorForm>();

  const relationship = watch('referenceEditor.relationship');

  const businessNameRequired = useMemo(
    () =>
      (
        [
          NodifiEnumValuesRelationship.Accountant,
          NodifiEnumValuesRelationship.Trade,
          NodifiEnumValuesRelationship.WorkColleague,
          NodifiEnumValuesRelationship.LandlordREAgent,
        ] as string[]
      ).includes(relationship),
    [relationship]
  );

  return (
    <Stack spacing={1.5}>
      <Grid container spacing={2} rowSpacing={{ xs: 0 }}>
        <Grid xs={12} sm={6}>
          <FieldWrapper
            fieldId="relationship"
            label="Relationship"
            error={!!errors.referenceEditor?.relationship}
            errorMessage={errors.referenceEditor?.relationship?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="referenceEditor.relationship"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete<{ label: string; value: string }>
                    id="relationship"
                    onChange={(_, data) => {
                      setValue('referenceEditor.businessName', '');
                      onChange(data?.value);
                    }}
                    disabled={RelationshipOptions[referenceBaseType].length === 1}
                    value={RelationshipOptions[referenceBaseType].find((o) => o.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={RelationshipOptions[referenceBaseType] || []}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </Grid>

        {businessNameRequired ? (
          <Grid xs={12} sm={6}>
            <FieldWrapper
              fieldId="businessName"
              label="Business Name"
              error={!!errors.referenceEditor?.businessName}
              errorMessage={errors.referenceEditor?.businessName?.message}
              renderField={(error) => (
                <TextField error={error} id={'businessName'} {...register('referenceEditor.businessName')} />
              )}
            />
          </Grid>
        ) : (
          <Grid xs={12} sm={6} />
        )}

        <Grid xs={12} sm={6}>
          <FieldWrapper
            fieldId="contactName"
            label="Contact Name"
            error={!!errors.referenceEditor?.contactName}
            errorMessage={errors.referenceEditor?.contactName?.message}
            renderField={(error) => (
              <TextField id={'contactName'} error={error} {...register('referenceEditor.contactName')} />
            )}
          />
        </Grid>

        <Grid xs={12} sm={6}>
          <FieldWrapper
            fieldId="contactNumber"
            label="Phone Number"
            error={!!errors.referenceEditor?.contactPhone}
            errorMessage={errors.referenceEditor?.contactPhone?.message}
            renderField={(error) => (
              <TextField id={'contactNumber'} error={error} {...register('referenceEditor.contactPhone')} />
            )}
          />
        </Grid>

        <Grid xs={12} sm={12}>
          <FieldWrapper
            fieldId="email"
            label="Email"
            error={!!errors.referenceEditor?.email}
            errorMessage={errors.referenceEditor?.email?.message}
            renderField={(error) => <TextField error={error} id={'email'} {...register('referenceEditor.email')} />}
          />
        </Grid>
      </Grid>

      <Stack spacing={1}>
        <Typography variant="h4">Address</Typography>

        <Grid>
          <Grid xs={12} sm={12}>
            <FieldWrapper
              fieldId="address"
              label="Address"
              error={!!errors.referenceEditor?.address}
              errorMessage={errors.referenceEditor?.address?.message}
              renderField={(error) => (
                <TextField error={error} id={'address'} {...register('referenceEditor.address')} />
              )}
            />
          </Grid>
        </Grid>
      </Stack>
    </Stack>
  );
};
