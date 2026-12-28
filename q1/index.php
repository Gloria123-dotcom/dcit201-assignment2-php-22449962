<?php
declare(strict_types=1);
require_once __DIR__ . '/StudentRecord.php';
$r = new StudentRecord('22449962', '  Gloria Wireko  ');
echo "Student: {$r->getName()} ({$r->studentId})\n";
echo "Valid DCIT 201: " . ($r->addScore('DCIT 201', 84) ? 'OK' : 'NO') . "\n";
echo "Over 100: " . ($r->addScore('DCIT 203', 105) ? 'OK' : 'NO') . "\n";
echo "Duplicate: " . ($r->addScore('DCIT 201', 90) ? 'OK' : 'NO') . "\n";
echo "Bad code: " . ($r->addScore('dcit201', 80) ? 'OK' : 'NO') . "\n";
echo "Avg: {$r->getAverage()} | Grade DCIT 201: {$r->getGrade('DCIT 201')}\n";
try { $r->setName(' '); } catch (InvalidArgumentException $e) { echo "Empty name rejected\n"; }
echo "scores private: " . ((new ReflectionProperty(StudentRecord::class, 'scores'))->isPrivate() ? 'yes' : 'no') . "\n";
try { $r->studentId = '11111111'; } catch (Error $e) { echo "studentId immutable\n"; }
