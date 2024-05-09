import z from 'zod';

export const groupSettingColorEditSchema = z.object({
  primaryColour: z.string(),
  secondaryColour: z.string(),
  tertiaryColour: z.string(),
  sidebarColour: z.string(),
  sidebarTextColour: z.string(),
});

export type GroupSettingColorEditSchemaType = z.infer<typeof groupSettingColorEditSchema>;
