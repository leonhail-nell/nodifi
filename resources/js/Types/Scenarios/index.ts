import { type TypeOfEnumsScenariosScenarioType } from '@/Types';

export type ScenarioBase = {
  owner: number;
  group: number;
  type: TypeOfEnumsScenariosScenarioType;
};

export type ScenarioDetails = {
  name: string;
  abn: string;
  gst: boolean;
  description: string;
  strengths: string;
  concerns: string;
  notes: string;
};

export type ScenarioForm = ScenarioBase & ScenarioDetails;
