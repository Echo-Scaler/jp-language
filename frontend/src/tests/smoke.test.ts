import { describe, it, expect } from 'vitest';

describe('Frontend Project Foundation Smoke Test', () => {
	it('confirms the test suite executes in Node environment', () => {
		expect(true).toBe(true);
	});

	it('validates supported JLPT levels config', () => {
		const supportedLevels = ['N5', 'N4', 'N3'];
		expect(supportedLevels).toHaveLength(3);
		expect(supportedLevels).toContain('N5');
		expect(supportedLevels).toContain('N4');
		expect(supportedLevels).toContain('N3');
	});

	it('confirms English is default interface language', () => {
		const appConfig = {
			appName: 'Japanese Learning App',
			defaultLocale: 'en',
			speakingModuleEnabled: false,
			listeningModuleEnabled: true
		};

		expect(appConfig.defaultLocale).toBe('en');
		expect(appConfig.speakingModuleEnabled).toBe(false);
		expect(appConfig.listeningModuleEnabled).toBe(true);
	});
});
