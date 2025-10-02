import { type TypeOfEnumsScenariosScenarioType } from '@nodifi/types';

export type ScenarioBase = {
  owner: string | undefined;
  group: string | undefined;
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
